<?php

declare(strict_types=1);

namespace app\models;

class Client extends BaseModel {
    protected $allowedSorts = [
        'id'     => 'id',
        'nom'    => 'nom',
        'prenom' => 'prenom',
        'email'  => 'email',
    ];

    public function all(): array {
        return $this->query('SELECT id, nom, prenom, email FROM v_client_actif ORDER BY id DESC')->fetchAll();
    }

    public function find(int $id): ?array {
        $row = $this->query(
            'SELECT id, nom, prenom, email FROM v_client_actif WHERE id = :id',
            ['id' => $id]
        )->fetch();

        return $row ?: null;
    }

    public function findByEmail(string $email): ?array {
        $row = $this->query(
            'SELECT id, nom, prenom, email FROM client WHERE email = :email',
            ['email' => $email]
        )->fetch();

        return $row ?: null;
    }

    public function create(array $payload, ?string $submissionToken = null, ?int $userId = null): int {
        $this->db->beginTransaction();
        try {
            $this->query(
                'INSERT INTO client (nom, prenom, email) VALUES (:nom, :prenom, :email)',
                ['nom' => $payload['nom'], 'prenom' => $payload['prenom'], 'email' => $payload['email']]
            );
            $id = $this->lastInsertId();
            if ($submissionToken !== null) {
                (new FormSubmission($this->db))->record($submissionToken, $userId, '/clients');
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
            'UPDATE client SET nom = :nom, prenom = :prenom, email = :email WHERE id = :id',
            [
                'id'     => (int) $payload['id'],
                'nom'    => $payload['nom'],
                'prenom' => $payload['prenom'],
                'email'  => $payload['email'],
            ]
        )->rowCount() > 0;
    }

    protected function buildCriteria(array $payload): array {
        $whereParts = [];
        $params = [];
        $index = 0;

        $search = trim((string) ($payload['q'] ?? ''));
        if ($search !== '') {
            $pNom = ':q_nom_' . (++$index);
            $pPrenom = ':q_prenom_' . (++$index);
            $pEmail = ':q_email_' . (++$index);

            $whereParts[] = "(nom LIKE {$pNom} OR prenom LIKE {$pPrenom} OR email LIKE {$pEmail})";
            $likeValue = '%' . $search . '%';
            $params[$pNom] = $likeValue;
            $params[$pPrenom] = $likeValue;
            $params[$pEmail] = $likeValue;
        }

        $filters = is_array($payload['filters'] ?? null) ? $payload['filters'] : [];
        if (!empty($filters['email'])) {
            $pEmailExact = ':email_exact_' . (++$index);
            $whereParts[] = "email = {$pEmailExact}";
            $params[$pEmailExact] = trim((string) $filters['email']);
        }

        $whereSql = $whereParts !== [] ? 'WHERE ' . implode(' AND ', $whereParts) : '';

        return [
            'where_sql' => $whereSql,
            'params'    => $params,
        ];
    }

    protected function paginateQuery(array $payload): array {
        $criteria = $this->buildCriteria($payload);
        $whereSql = $criteria['where_sql'];
        $params = $criteria['params'];

        $countSql = "SELECT COUNT(*) AS total FROM v_client_actif {$whereSql}";
        /** @var \PDOStatement $countStmt */
        $countStmt = $this->db->prepare($countSql);
        foreach ($params as $key => $value) {
            $countStmt->bindValue($key, $value, \PDO::PARAM_STR);
        }
        $countStmt->execute();
        $countRow = $countStmt->fetch(\PDO::FETCH_ASSOC);
        $total = (int) ($countRow['total'] ?? 0);

        $limit = max(1, (int) ($payload['per_page'] ?? 15));
        $offset = max(0, (int) ($payload['offset'] ?? 0));
        $orderBy = $this->resolveOrderBy($payload);
        $dataSql = "SELECT id, nom, prenom, email
                    FROM v_client_actif
                    {$whereSql}
                    ORDER BY {$orderBy}
                    LIMIT :limit OFFSET :offset";

        /** @var \PDOStatement $stmt */
        $stmt = $this->db->prepare($dataSql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, \PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(\PDO::FETCH_ASSOC),
            'total' => $total,
        ];
    }

    public function listPaginated(array $payload): array {
        return $this->paginateQuery($payload);
    }

    public function validateInput(array $payload) {
        $errors = null;

        if ($payload['nom'] === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($payload['nom']) > 100) {
            $errors['nom'] = 'Le nom ne doit pas dépasser 100 caractères.';
        }

        if ($payload['prenom'] === '') {
            $errors['prenom'] = 'Le prénom est obligatoire.';
        } elseif (mb_strlen($payload['prenom']) > 100) {
            $errors['prenom'] = 'Le prénom ne doit pas dépasser 100 caractères.';
        }

        if ($payload['email'] === '') {
            $errors['email'] = 'L\'adresse e-mail est obligatoire.';
        } elseif (!filter_var($payload['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Le format de l\'adresse e-mail est invalide.';
        } elseif ($this->findByEmail($payload['email']) !== null) {
            $errors['email'] = 'Un client avec cette adresse e-mail existe déjà.';
        }
        return $errors;
    }

    public function softDelete(int $id, int $deletedBy): bool {
        if ($id <= 0 || $deletedBy <= 0) {
            return false;
        }

        $stmt = $this->db->prepare(
            'UPDATE client
         SET deleted_at = :deleted_at, deleted_by = :deleted_by
         WHERE id = :id
           AND deleted_at IS NULL'
        );
        $stmt->bindValue(':deleted_at', date('Y-m-d H:i:s'), \PDO::PARAM_STR);
        $stmt->bindValue(':deleted_by', $deletedBy, \PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function listTrashPaginated(array $payload): array {
        $search = trim((string) ($payload['q'] ?? ''));
        $whereSql = 'WHERE c.deleted_at IS NOT NULL';
        $params = [];
        if ($search !== '') {
            $whereSql .= ' AND (CAST(c.id AS TEXT) LIKE :q_id OR c.nom LIKE :q_nom OR c.prenom LIKE :q_prenom OR c.email LIKE :q_email)';
            $like = '%' . $search . '%';
            $params = [':q_id' => $like, ':q_nom' => $like, ':q_prenom' => $like, ':q_email' => $like];
        }

        $count = $this->db->prepare("SELECT COUNT(*) FROM client c {$whereSql}");
        foreach ($params as $key => $value) {
            $count->bindValue($key, $value, \PDO::PARAM_STR);
        }
        $count->execute();
        $total = (int) $count->fetchColumn();

        $limit = max(1, min(100, (int) ($payload['per_page'] ?? 15)));
        $offset = max(0, (int) ($payload['offset'] ?? 0));
        $stmt = $this->db->prepare(
            "SELECT c.id, c.nom, c.prenom, c.email, c.deleted_at, c.deleted_by,
                    COALESCE(u.prenom || ' ' || u.nom, 'Compte #' || c.deleted_by, 'Inconnu') AS deleted_by_name,
                    EXISTS (SELECT 1 FROM commande co WHERE co.client_id = c.id) AS has_orders
             FROM client c
             LEFT JOIN user u ON u.id = c.deleted_by
             {$whereSql}
             ORDER BY c.deleted_at DESC, c.id DESC
             LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, \PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return ['items' => $stmt->fetchAll(\PDO::FETCH_ASSOC), 'total' => $total];
    }

    public function restore(int $id): bool {
        return $this->query(
            'UPDATE client SET deleted_at = NULL, deleted_by = NULL WHERE id = :id AND deleted_at IS NOT NULL',
            ['id' => $id]
        )->rowCount() > 0;
    }

    public function forceDelete(int $id): bool {
        $eligible = $this->query(
            'SELECT 1 FROM client WHERE id = :id AND deleted_at IS NOT NULL',
            ['id' => $id]
        )->fetchColumn();
        if (!$eligible) {
            return false;
        }
        if ($this->clientHasOrders($id)) {
            throw new \RuntimeException('Client encore lié à des commandes.');
        }

        return $this->query(
            'DELETE FROM client WHERE id = :id AND deleted_at IS NOT NULL',
            ['id' => $id]
        )->rowCount() > 0;
    }

    public function emptyTrash(): int {
        $linkedClients = (int) $this->query(
            'SELECT COUNT(*) FROM client c
             WHERE c.deleted_at IS NOT NULL
               AND EXISTS (SELECT 1 FROM commande co WHERE co.client_id = c.id)'
        )->fetchColumn();
        if ($linkedClients > 0) {
            throw new \RuntimeException('La corbeille contient des clients liés à des commandes.');
        }

        return $this->query('DELETE FROM client WHERE deleted_at IS NOT NULL')->rowCount();
    }

    private function clientHasOrders(int $id): bool {
        return (bool) $this->query(
            'SELECT 1 FROM commande WHERE client_id = :client_id LIMIT 1',
            ['client_id' => $id]
        )->fetchColumn();
    }
}
