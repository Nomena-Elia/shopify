<?php

declare(strict_types=1);

namespace app\models;

class AuditLog extends BaseModel {

    public function record(
        string $actionCode,
        ?array $actor,
        bool $success,
        ?string $objectType = null,
        int|string|null $objectId = null,
        string $description = '',
        ?string $attemptedEmail = null
    ): void {
        $actionId = $this->query(
            'SELECT id FROM audit_action WHERE code = :code',
            ['code' => $actionCode]
        )->fetchColumn();

        if ($actionId === false) {
            throw new \RuntimeException('Action d’audit inconnue : ' . $actionCode);
        }

        $this->query(
            'INSERT INTO audit_log
                (action_id, action_description, user_id, user_email, user_role, success, object_type, object_id)
             VALUES
                (:action_id, :action_description, :user_id, :user_email, :user_role, :success, :object_type, :object_id)',
            [
                'action_id' => (int) $actionId,
                'action_description' => $description,
                'user_id' => $actor['id'] ?? null,
                'user_email' => $attemptedEmail ?? ($actor['email'] ?? null),
                'user_role' => $actor['role_label'] ?? null,
                'success' => $success ? 1 : 0,
                'object_type' => $objectType,
                'object_id' => $objectId === null ? null : (string) $objectId,
            ]
        );
    }

    public function actionOptions(): array {
        return $this->query(
            'SELECT id, label FROM audit_action ORDER BY label COLLATE NOCASE'
        )->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function listPaginated(array $filters): array {
        $where = [];
        $params = [];

        if ((int) ($filters['action_id'] ?? 0) > 0) {
            $where[] = 'l.action_id = :action_id';
            $params[':action_id'] = (int) $filters['action_id'];
        }
        if (($filters['user'] ?? '') !== '') {
            $where[] = '(l.user_email LIKE :user_email OR CAST(l.user_id AS TEXT) = :user_id)';
            $params[':user_email'] = '%' . $filters['user'] . '%';
            $params[':user_id'] = $filters['user'];
        }
        if (($filters['date_from'] ?? '') !== '') {
            $where[] = "l.created_at >= :date_from";
            $params[':date_from'] = $filters['date_from'] . ' 00:00:00';
        }
        if (($filters['date_to'] ?? '') !== '') {
            $where[] = "l.created_at < datetime(:date_to, '+1 day')";
            $params[':date_to'] = $filters['date_to'];
        }

        $whereSql = $where === [] ? '' : 'WHERE ' . implode(' AND ', $where);
        $countStmt = $this->db->prepare(
            "SELECT COUNT(*) FROM audit_log l {$whereSql}"
        );
        foreach ($params as $key => $value) {
            $countStmt->bindValue($key, $value, is_int($value) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();

        $limit = min(100, max(1, (int) ($filters['per_page'] ?? 25)));
        $offset = max(0, (int) ($filters['offset'] ?? 0));
        $stmt = $this->db->prepare(
            "SELECT l.id, a.label AS action_label, a.code AS action_code,
                    l.action_description, l.user_id, l.user_email, l.user_role,
                    l.success, l.object_type, l.object_id, l.created_at
             FROM audit_log l
             INNER JOIN audit_action a ON a.id = l.action_id
             {$whereSql}
             ORDER BY l.created_at DESC, l.id DESC
             LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, is_int($value) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return ['items' => $stmt->fetchAll(\PDO::FETCH_ASSOC), 'total' => $total];
    }
}
