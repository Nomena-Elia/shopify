<?php

declare(strict_types=1);

namespace app\models;

use DateTimeImmutable;

class Commande extends BaseModel {
    protected $allowedSorts = [
        'id' => 'c.id',
        'date_commande' => 'c.date_commande',
        'client' => 'cl.nom',
        'total' => 'total',
    ];

    public function all(): array {
        $sql = 'SELECT c.id, c.client_id, c.date_commande, s.code AS statut, s.label AS statut_label, cl.nom, cl.prenom, cl.email,
                       COUNT(cd.id) AS nombre_lignes, COALESCE(SUM(cd.quantite * cd.prix), 0) AS total
                FROM commande c
                INNER JOIN client cl ON cl.id = c.client_id
                LEFT JOIN statut s ON s.id = c.statut_id
                LEFT JOIN commande_details cd ON cd.commande_id = c.id
                GROUP BY c.id
                ORDER BY c.date_commande DESC, c.id DESC';

        return $this->query($sql)->fetchAll();
    }

    public function valider(array $input) {
        $errors = null;
        $clientId = filter_var($input['client_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($clientId === false || (new Client())->find((int) $clientId) === null) {
            $errors['client_id'] = 'Sélectionnez un client valide.';
        }

        $date = (string) ($input['date_commande'] ?? '');
        $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if ($parsedDate === false || $parsedDate->format('Y-m-d') !== $date) {
            $errors['date_commande'] = 'Saisissez une date valide.';
        }

        if(isset($input['statut_id'])) {
            $statutModel = new Statut();
            $statut = $statutModel->find($input['statut_id']);
            if($statut === null) {
                $errors['statut_id'] = 'Selectionnez un statut valide';
            }
        }
        return $errors;
    }

    protected function buildCriteria(array $payload): array {
        $whereParts = [];
        $params = [];
        $search = trim((string) ($payload['q'] ?? ''));

        if ($search !== '') {
            $whereParts[] = '(CAST(c.id AS TEXT) LIKE :q_id OR cl.nom LIKE :q_nom OR cl.prenom LIKE :q_prenom OR cl.email LIKE :q_email)';
            $like = '%' . $search . '%';
            $params[':q_id'] = $like;
            $params[':q_nom'] = $like;
            $params[':q_prenom'] = $like;
            $params[':q_email'] = $like;
        }

        $filters = is_array($payload['filters'] ?? null) ? $payload['filters'] : [];
        $clientId = filter_var($filters['client_id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if ($clientId !== false && $clientId !== null) {
            $whereParts[] = 'c.client_id = :client_id';
            $params[':client_id'] = (int) $clientId;
        }
        foreach (['date_min' => '>=', 'date_max' => '<='] as $key => $operator) {
            $date = (string) ($filters[$key] ?? '');
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) === 1) {
                $whereParts[] = 'c.date_commande ' . $operator . ' :' . $key;
                $params[':' . $key] = $date;
            }
        }
        if ((string) ($filters['retard'] ?? '') === '1') {
            $whereParts[] = "EXISTS (SELECT 1 FROM statut s WHERE s.id = c.statut_id AND s.code IN ('draft', 'validated'))
                             AND date(c.date_commande) <= date('now', '-7 days')";
        }
        $status = (int) ($filters['statut'] ?? -1);
        if($status !== -1) {
            $whereParts[] = 'c.statut_id = :statut_id';
            $params[':statut_id'] = $status;
        }

        return [
            'where_sql' => $whereParts !== [] ? 'WHERE ' . implode(' AND ', $whereParts) : '',
            'params' => $params,
        ];
    }

    protected function resolveOrderBy(array $payload): string {
        $sort = (string) ($payload['sort'] ?? 'date_commande');
        $column = $this->allowedSorts[$sort] ?? 'c.date_commande';
        $direction = strtolower((string) ($payload['dir'] ?? 'desc')) === 'asc' ? 'ASC' : 'DESC';
        $tieBreaker = $sort === 'id' ? '' : ', c.id DESC';
        return $column . ' ' . $direction . $tieBreaker;
    }

    public function compter(array $payload) {
        $criteria = $this->buildCriteria($payload);
        $whereSql = $criteria['where_sql'];
        $params = $criteria['params'];
        $countStmt = $this->db->prepare(
            "SELECT COUNT(*) FROM commande c INNER JOIN client cl ON cl.id = c.client_id {$whereSql}"
        );
        foreach ($params as $key => $value) {
            $countStmt->bindValue($key, $value, is_int($value) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();
        return $total;
    }

    protected function paginateQuery(array $payload): array {
        $criteria = $this->buildCriteria($payload);
        $whereSql = $criteria['where_sql'];
        $params = $criteria['params'];

        $countStmt = $this->db->prepare(
            "SELECT COUNT(*) FROM commande c INNER JOIN client cl ON cl.id = c.client_id {$whereSql}"
        );
        foreach ($params as $key => $value) {
            $countStmt->bindValue($key, $value, is_int($value) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();

        $sumStmt = $this->db->prepare(
            "SELECT COALESCE(SUM(cd.quantite * cd.prix), 0)
             FROM commande c
             INNER JOIN client cl ON cl.id = c.client_id
             LEFT JOIN commande_details cd ON cd.commande_id = c.id
             {$whereSql}"
        );
        foreach ($params as $key => $value) {
            $sumStmt->bindValue($key, $value, is_int($value) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        }
        $sumStmt->execute();
        $sumTotal = (float) $sumStmt->fetchColumn();

        $limit = max(1, min(100, (int) ($payload['per_page'] ?? 15)));
        $offset = max(0, (int) ($payload['offset'] ?? 0));
        $orderBy = $this->resolveOrderBy($payload);
        $sql = "SELECT c.id, c.client_id, c.date_commande, c.statut_id, cl.nom, cl.prenom, cl.email, s.code AS statut, s.label AS statut_label,
                       COUNT(cd.id) AS nombre_lignes,
                       COALESCE(SUM(cd.quantite * cd.prix), 0) AS total
                FROM commande c
                INNER JOIN client cl ON cl.id = c.client_id
                LEFT JOIN statut s ON s.id = c.statut_id
                LEFT JOIN commande_details cd ON cd.commande_id = c.id
                {$whereSql}
                GROUP BY c.id
                ORDER BY {$orderBy}
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, is_int($value) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(\PDO::FETCH_ASSOC),
            'total' => $total,
            'sum_total' => $sumTotal,
        ];
    }

    public function listPaginated(array $payload): array {
        return $this->paginateQuery($payload);
    }

    public function find(int $id): ?array {
        $row = $this->query(
            'SELECT c.id, c.client_id, c.statut_id, c.date_commande, s.code AS statut, s.label AS statut_label, cl.nom, cl.prenom
             FROM commande c INNER JOIN client cl ON cl.id = c.client_id
             INNER JOIN statut s ON s.id = c.statut_id
             WHERE c.id = :id',
            ['id' => $id]
        )->fetch();

        return $row ?: null;
    }

    public function byClient(int $clientId): array {
        return $this->query(
            'SELECT c.id, c.client_id, c.statut_id, c.date_commande, s.code AS statut, s.label AS statut_label FROM commande c JOIN statut s ON s.id = c.statut_id WHERE client_id = :client_id ORDER BY date_commande DESC, c.id DESC',
            ['client_id' => $clientId]
        )->fetchAll();
    }

    public function create(array $payload): int {
        $draftStatus = (new Statut($this->db))->findByCode('draft');
        if ($draftStatus === null) {
            throw new \RuntimeException('Le statut initial « draft » est introuvable.');
        }
        $this->query(
            'INSERT INTO commande (client_id, date_commande, statut_id)
             VALUES (:client_id, :date_commande, :statut_id)',
            [
                'client_id' => (int) $payload['client_id'],
                'date_commande' => $payload['date_commande'] ?? date('Y-m-d'),
                'statut_id' => (int) $draftStatus['id'],
            ]
        );

        $commandeId = $this->lastInsertId();
        (new CommandeStatut($this->db))->create(
            $commandeId,
            (int) $draftStatus['id']
        );
        return $commandeId;
    }

    public function createWithDetails(array $payload, array $lines, ?string $submissionToken = null, ?int $submissionUserId = null): int {
        $draftStatus = (new Statut($this->db))->findByCode('draft');
        if ($draftStatus === null) {
            throw new \RuntimeException('Le statut initial « draft » est introuvable.');
        }

        $this->db->beginTransaction();
        try {
            $this->query(
                'INSERT INTO commande (client_id, date_commande, statut_id) VALUES (:client_id, :date_commande, :statut_id)',
                [
                    'client_id' => (int) $payload['client_id'],
                    'date_commande' => $payload['date_commande'],
                    'statut_id' => (int) $draftStatus['id'],
                ]
            );
            $commandeId = $this->lastInsertId();
            $this->insertLines($commandeId, $lines);
            (new CommandeStatut($this->db))->create(
                $commandeId,
                (int) $draftStatus['id']
            );
            if ($submissionToken !== null && $submissionUserId !== null) {
                (new FormSubmission($this->db))->record($submissionToken, $submissionUserId, '/commandes/' . $commandeId);
            }
            $this->db->commit();
            return $commandeId;
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function changeStatus(int $commandeId, int $statutId): string {
        $statutModel = new Statut($this->db);
        $targetStatus = $statutModel->find($statutId);
        if ($commandeId <= 0 || $targetStatus === null) {
            return 'invalid';
        }

        $this->db->beginTransaction();
        try {
            $commande = $this->query(
                'SELECT c.statut_id, s.code AS statut_code
                 FROM commande c INNER JOIN statut s ON s.id = c.statut_id
                 WHERE c.id = :id',
                ['id' => $commandeId]
            )->fetch(\PDO::FETCH_ASSOC);
            if (!$commande) {
                $this->db->rollBack();
                return 'not_found';
            }
            if ((int) $commande['statut_id'] === $statutId) {
                $this->db->commit();
                return 'unchanged';
            }
            if ($commande['statut_code'] === 'delivered' && $targetStatus['code'] === 'cancelled') {
                $this->db->rollBack();
                return 'delivered_cannot_cancel';
            }

            $this->query(
                'UPDATE commande SET statut_id = :statut_id WHERE id = :id',
                ['statut_id' => $statutId, 'id' => $commandeId]
            );
            (new CommandeStatut($this->db))->create($commandeId, $statutId, (int) $commande['statut_id']);
            $this->db->commit();

            return 'updated';
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function dashboardSummary(string $date): array {
        $row = $this->query(
            "SELECT COUNT(*) AS order_count,
                    COALESCE(SUM(
                        (SELECT COALESCE(SUM(cd.quantite * cd.prix), 0)
                         FROM commande_details cd
                         WHERE cd.commande_id = c.id)
                    ), 0) AS revenue,
                    COALESCE(SUM(CASE WHEN s.code = 'draft' THEN 1 ELSE 0 END), 0) AS pending_count
             FROM commande c
             LEFT JOIN statut s ON s.id = c.statut_id
             WHERE c.date_commande = :date",
            ['date' => $date]
        )->fetch(\PDO::FETCH_ASSOC);

        return [
            'order_count' => (int) ($row['order_count'] ?? 0),
            'revenue' => (float) ($row['revenue'] ?? 0),
            'pending_count' => (int) ($row['pending_count'] ?? 0),
        ];
    }

    public function overdueCount(int $days = 7): int {
        $days = max(1, min(365, $days));
        return (int) $this->query(
            "SELECT COUNT(*)
             FROM commande c
             INNER JOIN statut s ON s.id = c.statut_id
             WHERE s.code IN ('draft', 'validated')
               AND date(c.date_commande) <= date('now', :interval)",
            ['interval' => '-' . $days . ' days']
        )->fetchColumn();
    }

    public function dashboardOrderEvolution(string $date1, string $date2): array {
        return $this->query(
            'SELECT date_commande AS date, COUNT(*) AS order_count
             FROM commande
             WHERE date_commande BETWEEN :date1 AND :date2
             GROUP BY date_commande
             ORDER BY date_commande ASC',
            ['date1' => $date1, 'date2' => $date2]
        )->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function update(array $payload): bool {
        return $this->query(
            'UPDATE commande SET client_id = :client_id, date_commande = :date_commande WHERE id = :id',
            [
                'id' => (int) $payload['id'],
                'client_id' => (int) $payload['client_id'],
                'date_commande' => $payload['date_commande'],
            ]
        )->rowCount() > 0;
    }

    public function updateWithDetails(array $payload, array $lines): bool {
        $statut = (new Statut($this->db))->findByCode((string) ($payload['statut'] ?? ''));
        if ($statut === null) {
            throw new \InvalidArgumentException('Le statut de commande est invalide.');
        }

        $this->db->beginTransaction();
        try {
            $current = $this->query(
                'SELECT statut_id FROM commande WHERE id = :id',
                ['id' => (int) $payload['id']]
            )->fetch(\PDO::FETCH_ASSOC);
            if (!$current) {
                $this->db->rollBack();
                return false;
            }
            $currentStatus = (new Statut($this->db))->find((int) $current['statut_id']);
            if (($currentStatus['code'] ?? '') === 'delivered' && $statut['code'] === 'cancelled') {
                throw new \InvalidArgumentException('Une commande livrée ne peut pas être annulée.');
            }

            $this->query(
                'UPDATE commande SET client_id = :client_id, date_commande = :date_commande, statut_id = :statut_id WHERE id = :id',
                [
                    'id' => (int) $payload['id'],
                    'client_id' => (int) $payload['client_id'],
                    'date_commande' => $payload['date_commande'],
                    'statut_id' => (int) $statut['id'],
                ]
            )->rowCount() > 0;
            $this->query('DELETE FROM commande_details WHERE commande_id = :id', ['id' => (int) $payload['id']]);
            $this->insertLines((int) $payload['id'], $lines);
            if ((int) $current['statut_id'] !== (int) $statut['id']) {
                (new CommandeStatut($this->db))->create(
                    (int) $payload['id'],
                    (int) $statut['id'],
                    (int) $current['statut_id']
                );
            }
            $this->db->commit();
            return true;
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    private function insertLines(int $commandeId, array $lines): void {
        foreach ($lines as $line) {
            $this->query(
                'INSERT INTO commande_details (commande_id, produit_id, quantite, prix)
                 VALUES (:commande_id, :produit_id, :quantite, :prix)',
                [
                    'commande_id' => $commandeId,
                    'produit_id' => (int) $line['produit_id'],
                    'quantite' => (int) $line['quantite'],
                    'prix' => (float) $line['prix'],
                ]
            );
        }
    }

    public function delete(int $id): bool {
        $this->db->beginTransaction();
        try {
            $this->query('DELETE FROM commande_details WHERE commande_id = :id', ['id' => $id]);
            $deleted = $this->query('DELETE FROM commande WHERE id = :id', ['id' => $id])->rowCount() > 0;
            $this->db->commit();
            return $deleted;
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function cancel(int $id): bool {
        $status = (new Statut($this->db))->findByCode('cancelled');
        if ($status === null) {
            return false;
        }
        return $this->changeStatus($id, (int) $status['id']) === 'updated';
    }
}
