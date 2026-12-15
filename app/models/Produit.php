<?php

declare(strict_types=1);

namespace app\models;

class Produit extends BaseModel {
    protected $allowedSorts = [
        'id' => 'p.id',
        'label' => 'label',
        'prix' => 'prix',
    ];

    public function all(): array {
        return $this->query(
            "SELECT p.id, p.label, p.prix, p.image_path, {$this->stockBalanceSql()} AS stock
             FROM produit p WHERE p.deleted_at IS NULL ORDER BY p.id DESC"
        )->fetchAll();
    }

    public function find(int $id): ?array {
        $row = $this->query(
            "SELECT p.id, p.label, p.prix, p.image_path, {$this->stockBalanceSql()} AS stock
             FROM produit p WHERE p.id = :id AND p.deleted_at IS NULL",
            ['id' => $id]
        )->fetch();

        return $row ?: null;
    }

    public function create(array $payload, ?string $submissionToken = null): int {
        $initialStock = filter_var($payload['initial_stock'] ?? 0, FILTER_VALIDATE_INT);
        $stockUserId = (int) ($payload['stock_user_id'] ?? 0);
        if ($initialStock === false || $initialStock < 0 || $initialStock > 1000000000
            || ($initialStock > 0 && $stockUserId <= 0)) {
            throw new \InvalidArgumentException('Stock initial ou utilisateur invalide.');
        }
        $this->db->beginTransaction();
        try {
            $this->query(
                'INSERT INTO produit (label, prix, image_path) VALUES (:label, :prix, :image_path)',
                [
                    'label' => $payload['label'],
                    'prix'  => (float) $payload['prix'],
                    'image_path' => $payload['image_path'],
                ]
            );
            $id = $this->lastInsertId();
            if ($initialStock > 0) {
                $this->query(
                    "INSERT INTO mouvement_stock (produit_id, user_id, type, quantite, motif)
                     VALUES (:produit_id, :user_id, 'entree', :quantite, :motif)",
                    [
                        'produit_id' => $id,
                        'user_id' => $stockUserId,
                        'quantite' => $initialStock,
                        'motif' => 'Stock initial',
                    ]
                );
            }
            if ($submissionToken !== null) {
                (new FormSubmission($this->db))->record($submissionToken, $stockUserId, '/produits/' . $id);
            }
            $this->db->commit();
            return $id;
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $exception;
        }
    }

    public function update(array $payload): bool {
        return $this->query(
            'UPDATE produit SET label = :label, prix = :prix, image_path = :image_path WHERE id = :id',
            [
                'id'    => (int) $payload['id'],
                'label' => $payload['label'],
                'prix'  => (float) $payload['prix'],
                'image_path' => $payload['image_path'],
            ]
        )->rowCount() > 0;
    }

    private function stockBalanceSql(): string {
        return "COALESCE((SELECT SUM(CASE WHEN ms.type = 'entree' THEN ms.quantite ELSE -ms.quantite END)
                           FROM mouvement_stock ms WHERE ms.produit_id = p.id), 0)";
    }

    public function addStockMovement(int $produitId, int $userId, string $type, int $quantite, string $motif): string {
        $motif = trim($motif);
        if ($produitId <= 0 || $userId <= 0
            || !in_array($type, ['entree', 'sortie'], true)
            || $quantite <= 0 || $quantite > 1000000000
            || $motif === '' || mb_strlen($motif) > 255) {
            return 'invalid';
        }
        $this->db->beginTransaction();
        try {
            $productExists = $this->query(
                'SELECT 1 FROM produit WHERE id = :id AND deleted_at IS NULL',
                ['id' => $produitId]
            )->fetchColumn();
            if (!$productExists) {
                $this->db->commit();
                return 'not_found';
            }

            $sql = "INSERT INTO mouvement_stock (produit_id, user_id, type, quantite, motif)
                    SELECT :insert_produit_id, :user_id, :insert_type, :insert_quantite, :motif
                    FROM produit p
                    WHERE p.id = :where_produit_id AND p.deleted_at IS NULL
                      AND (:check_type = 'entree' OR {$this->stockBalanceSql()} >= :check_quantite)";
            $insert = $this->db->prepare($sql);
            $insert->bindValue(':insert_produit_id', $produitId, \PDO::PARAM_INT);
            $insert->bindValue(':user_id', $userId, \PDO::PARAM_INT);
            $insert->bindValue(':insert_type', $type, \PDO::PARAM_STR);
            $insert->bindValue(':insert_quantite', $quantite, \PDO::PARAM_INT);
            $insert->bindValue(':motif', $motif, \PDO::PARAM_STR);
            $insert->bindValue(':where_produit_id', $produitId, \PDO::PARAM_INT);
            $insert->bindValue(':check_type', $type, \PDO::PARAM_STR);
            $insert->bindValue(':check_quantite', $quantite, \PDO::PARAM_INT);
            $insert->execute();
            if ($insert->rowCount() === 0) {
                $this->db->commit();
                return 'insufficient_stock';
            }
            $this->db->commit();
            return 'recorded';
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $exception;
        }
    }

    public function getStockMovements(int $produitId): array {
        return $this->query(
            "SELECT ms.id, ms.type, ms.quantite, ms.motif, ms.created_at,
                    u.prenom, u.nom
             FROM mouvement_stock ms
             LEFT JOIN user u ON u.id = ms.user_id
             WHERE ms.produit_id = :produit_id
             ORDER BY ms.created_at DESC, ms.id DESC",
            ['produit_id' => $produitId]
        )->fetchAll();
    }

    private function getMostSoldQuery() {
        $query = "SELECT p.*, SUM(cd.quantite) AS qte FROM produit p
                    JOIN commande_details cd ON p.id = cd.produit_id
                    JOIN commande c ON c.id = cd.commande_id
                    WHERE p.deleted_at IS NULL AND c.date_commande >= date('now', '-' || :date_off || ' days')
                    GROUP BY p.id  
                    ORDER BY qte DESC
                    LIMIT :lim";
        return $query;
    }

    public function mostSold($limit = 5, $date_offset = 5) {
        $query = $this->getMostSoldQuery();
        return $this->query($query, [
            'date_off' => $date_offset,
            'lim' => $limit
        ])->fetchAll();
    }

    public function lowStockCount(int $threshold): int {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM produit p
             WHERE p.deleted_at IS NULL AND {$this->stockBalanceSql()} <= :seuil"
        );
        $stmt->bindValue(':seuil', max(0, $threshold), \PDO::PARAM_INT);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function softDelete(int $id, int $deletedBy): bool {
        if ($id <= 0 || $deletedBy <= 0) {
            return false;
        }
        return $this->query(
            'UPDATE produit SET deleted_at = :deleted_at, deleted_by = :deleted_by WHERE id = :id AND deleted_at IS NULL',
            ['deleted_at' => date('Y-m-d H:i:s'), 'deleted_by' => $deletedBy, 'id' => $id]
        )->rowCount() > 0;
    }

    public function listTrashPaginated(array $payload): array {
        $search = trim((string) ($payload['q'] ?? ''));
        $whereSql = 'WHERE p.deleted_at IS NOT NULL';
        $params = [];
        if ($search !== '') {
            $whereSql .= ' AND (CAST(p.id AS TEXT) LIKE :q_id OR p.label LIKE :q_label)';
            $like = '%' . $search . '%';
            $params = [':q_id' => $like, ':q_label' => $like];
        }
        $count = $this->db->prepare("SELECT COUNT(*) FROM produit p {$whereSql}");
        foreach ($params as $key => $value) $count->bindValue($key, $value, \PDO::PARAM_STR);
        $count->execute();
        $total = (int) $count->fetchColumn();
        $limit = max(1, min(100, (int) ($payload['per_page'] ?? 15)));
        $offset = max(0, (int) ($payload['offset'] ?? 0));
        $stmt = $this->db->prepare(
            "SELECT p.id, p.label, p.prix, p.image_path, p.deleted_at, p.deleted_by,
                    COALESCE(u.prenom || ' ' || u.nom, 'Compte #' || p.deleted_by, 'Inconnu') AS deleted_by_name,
                    EXISTS (SELECT 1 FROM commande_details cd WHERE cd.produit_id = p.id) AS has_orders
             FROM produit p LEFT JOIN user u ON u.id = p.deleted_by {$whereSql}
             ORDER BY p.deleted_at DESC, p.id DESC LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) $stmt->bindValue($key, $value, \PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return ['items' => $stmt->fetchAll(\PDO::FETCH_ASSOC), 'total' => $total];
    }

    public function restore(int $id): bool {
        return $this->query(
            'UPDATE produit SET deleted_at = NULL, deleted_by = NULL WHERE id = :id AND deleted_at IS NOT NULL',
            ['id' => $id]
        )->rowCount() > 0;
    }

    public function findDeleted(int $id): ?array {
        $row = $this->query(
            'SELECT id, label, prix, image_path, deleted_at, deleted_by
             FROM produit WHERE id = :id AND deleted_at IS NOT NULL',
            ['id' => $id]
        )->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function forceDelete(int $id): bool {
        $eligible = $this->query('SELECT 1 FROM produit WHERE id = :id AND deleted_at IS NOT NULL', ['id' => $id])->fetchColumn();
        if (!$eligible) return false;
        if ($this->productHasOrders($id)) throw new \RuntimeException('Produit utilisé dans une commande.');
        $this->db->beginTransaction();
        try {
            $this->query('DELETE FROM categorie_produit WHERE produit_id = :id', ['id' => $id]);
            $this->query('DELETE FROM historique_prix_produit WHERE produit_id = :id', ['id' => $id]);
            $deleted = $this->query('DELETE FROM produit WHERE id = :id AND deleted_at IS NOT NULL', ['id' => $id])->rowCount() > 0;
            $this->db->commit();
            return $deleted;
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $exception;
        }
    }

    public function emptyTrash(): array {
        $rows = $this->query(
            'SELECT id, image_path FROM produit p WHERE deleted_at IS NOT NULL
             AND NOT EXISTS (SELECT 1 FROM commande_details cd WHERE cd.produit_id = p.id)'
        )->fetchAll(\PDO::FETCH_ASSOC);
        $linked = (int) $this->query(
            'SELECT COUNT(*) FROM produit p WHERE deleted_at IS NOT NULL
             AND EXISTS (SELECT 1 FROM commande_details cd WHERE cd.produit_id = p.id)'
        )->fetchColumn();
        $deleted = 0;
        foreach ($rows as $row) {
            if ($this->forceDelete((int) $row['id'])) $deleted++;
        }
        return ['deleted' => $deleted, 'linked' => $linked, 'images' => array_column($rows, 'image_path')];
    }

    private function productHasOrders(int $id): bool {
        return (bool) $this->query('SELECT 1 FROM commande_details WHERE produit_id = :id LIMIT 1', ['id' => $id])->fetchColumn();
    }

    public static function normalizeInput($data): array {
        $label = is_array($data) ? ($data['label'] ?? '') : ($data->label ?? '');
        $prix = is_array($data) ? ($data['prix'] ?? '') : ($data->prix ?? '');
        $initialStock = is_array($data) ? ($data['initial_stock'] ?? 0) : ($data->initial_stock ?? 0);
        return [
            'label' => trim((string) $label),
            'prix' => trim((string) $prix),
            'initial_stock' => trim((string) $initialStock),
        ];
    }

    public function validateInput(array $payload, bool $validateInitialStock = true): array {
        $errors = [];
        $label = trim((string) ($payload['label'] ?? ''));
        $prix = $payload['prix'] ?? '';
        if ($label === '') {
            $errors['label'] = 'Le nom du produit est obligatoire.';
        } elseif (mb_strlen($label) > 255) {
            $errors['label'] = 'Le nom ne doit pas dépasser 255 caractères.';
        }
        if ($prix === '' || !is_numeric($prix) || !is_finite((float) $prix) || (float) $prix < 0) {
            $errors['prix'] = 'Saisissez un prix valide supérieur ou égal à 0.';
        }
        if ($validateInitialStock) {
            $stock = filter_var($payload['initial_stock'] ?? null, FILTER_VALIDATE_INT);
            if ($stock === false || $stock === null || $stock < 0 || $stock > 1000000000) {
                $errors['initial_stock'] = 'Saisissez une quantité entière comprise entre 0 et 1 000 000 000.';
            }
        }
        return $errors;
    }

    /** Build the same criteria structure used by Client::buildCriteria(). */
    protected function buildCriteria(array $payload): array {
        $whereParts = ['p.deleted_at IS NULL'];
        $params = [];
        $search = trim((string) ($payload['q'] ?? ''));

        if ($search !== '') {
            $whereParts[] = 'p.label LIKE :q_label';
            $params[':q_label'] = '%' . $search . '%';
        }

        $filters = is_array($payload['filters'] ?? null) ? $payload['filters'] : [];
        if ((string) ($filters['stock_bas'] ?? '') === '1') {
            $threshold = filter_var($filters['seuil'] ?? null, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 0, 'max_range' => 1000000000],
            ]);
            if ($threshold !== false && $threshold !== null) {
                $whereParts[] = $this->stockBalanceSql() . ' <= :seuil_stock';
                $params[':seuil_stock'] = $threshold;
            }
        }
        $categoryId = filter_var($filters['categorie_id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if ($categoryId !== false && $categoryId !== null) {
            $whereParts[] = 'EXISTS (
                SELECT 1 FROM categorie_produit cp
                WHERE cp.produit_id = p.id AND cp.categorie_id = :categorie_id
            )';
            $params[':categorie_id'] = (int) $categoryId;
        }

        foreach (['prix_min' => '>=', 'prix_max' => '<='] as $key => $operator) {
            $value = $filters[$key] ?? null;
            if ($value !== null && $value !== '' && is_numeric($value) && is_finite((float) $value) && (float) $value >= 0) {
                $whereParts[] = 'p.prix ' . $operator . ' :' . $key;
                $params[':' . $key] = (float) $value;
            }
        }

        return [
            'where_sql' => $whereParts !== [] ? 'WHERE ' . implode(' AND ', $whereParts) : '',
            'params' => $params,
        ];
    }

    /** Apply criteria, sorting and pagination to the product cards query. */
    protected function paginateQuery(array $payload, $lim = 5, $date_offset = 5): array {
        $criteria = $this->buildCriteria($payload);
        $whereSql = $criteria['where_sql'];
        $params = $criteria['params'];

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM produit p {$whereSql}");
        foreach ($params as $key => $value) {
            $countStmt->bindValue($key, $value, is_int($value) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();

        $limit = max(1, min(45, (int) ($payload['per_page'] ?? 9)));
        $offset = max(0, (int) ($payload['offset'] ?? 0));
        $orderBy = $this->resolveOrderBy($payload);
        $sqlMostSold = $this->getMostSoldQuery();
        $stockBalanceSql = $this->stockBalanceSql();
        $sql = "SELECT p.id, p.label, p.prix, p.image_path, {$stockBalanceSql} AS stock,
                       CASE WHEN {$stockBalanceSql} <= :stock_threshold THEN 1 ELSE 0 END AS is_low,
                       (SELECT GROUP_CONCAT(c.label, ', ')
                        FROM categorie_produit cp
                        INNER JOIN categorie c ON c.id = cp.categorie_id
                        WHERE cp.produit_id = p.id) AS categories,
                       CASE
                        WHEN ms.id IS NOT NULL THEN 1
                        ELSE 0
                        END AS in_most_sold 
                FROM produit p
                LEFT JOIN ($sqlMostSold) AS ms ON ms.id = p.id
                {$whereSql}
                ORDER BY {$orderBy}
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, is_int($value) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        }
        $stockThreshold = filter_var($payload['stock_threshold'] ?? 5, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0, 'max_range' => 1000000000],
        ]);
        $stmt->bindValue(':stock_threshold', $stockThreshold === false ? 5 : $stockThreshold, \PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->bindValue(':lim', $lim, \PDO::PARAM_INT);
        $stmt->bindValue(':date_off', $date_offset, \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(\PDO::FETCH_ASSOC),
            'total' => $total,
        ];
    }

    public function listPaginated(array $payload): array {
        return $this->paginateQuery($payload);
    }

    public function getCategories(int $produitId): array {
        $sql = 'SELECT c.id, c.label
                FROM categorie c
                INNER JOIN categorie_produit cp ON cp.categorie_id = c.id
                WHERE cp.produit_id = :produit_id
                ORDER BY c.label ASC';

        return $this->query($sql, ['produit_id' => $produitId])->fetchAll();
    }

    public function suggestionsByCategory(int $produitId, int $limit = 4): array {
        $sql = "SELECT p.id, p.label, p.prix, p.image_path,
                       GROUP_CONCAT(c.label, ', ') AS categories,
                       COUNT(DISTINCT cp.categorie_id) AS common_categories
                FROM produit p
                INNER JOIN categorie_produit cp ON cp.produit_id = p.id
                INNER JOIN categorie c ON c.id = cp.categorie_id
                WHERE p.deleted_at IS NULL AND p.id <> :exclude_id
                  AND cp.categorie_id IN (
                      SELECT source_cp.categorie_id
                      FROM categorie_produit source_cp
                      WHERE source_cp.produit_id = :source_id
                  )
                GROUP BY p.id
                ORDER BY common_categories DESC, p.id DESC
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':exclude_id', $produitId, \PDO::PARAM_INT);
        $stmt->bindValue(':source_id', $produitId, \PDO::PARAM_INT);
        $stmt->bindValue(':limit', max(1, min(12, $limit)), \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getPriceHistory(int $produitId): array {
        $sql = 'SELECT id, produit_id, date_changement, prix_ancien
                FROM historique_prix_produit
                WHERE produit_id = :produit_id
                ORDER BY id DESC';

        return $this->query($sql, ['produit_id' => $produitId])->fetchAll();
    }
}
