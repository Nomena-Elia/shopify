<?php

declare(strict_types=1);

namespace app\models;

class User extends BaseModel {
    protected $allowedSorts = [
        'id' => 'u.id',
        'nom' => 'u.nom',
        'prenom' => 'u.prenom',
        'email' => 'u.email',
        'role' => 'role_label',
        'actif' => 'u.actif',
    ];

    public function find(int $id): ?array {
        $sql = 'SELECT u.id, u.nom, u.prenom, u.email, u.role_id, u.validated_at, u.actif, r.label AS role_label
                FROM user u
                LEFT JOIN user_role r ON r.id = u.role_id
                WHERE u.id = :id';
        $row = $this->query($sql, ['id' => $id])->fetch();

        return $row ?: null;
    }

    public function findByEmail(string $email): ?array {
        $email = mb_strtolower(trim($email));
        $sql = 'SELECT u.id, u.nom, u.prenom, u.email, u.password_hash, u.role_id,
               u.validated_at, u.email_verified_at, u.pending_email, u.actif, r.label AS role_label
                FROM user u
                LEFT JOIN user_role r ON r.id = u.role_id
                WHERE u.email = :email';
        $row = $this->query($sql, ['email' => $email])->fetch();

        return $row ?: null;
    }

    public function findProfile(int $id): ?array {
        $row = $this->query(
            'SELECT id, nom, prenom, email, email_verified_at, pending_email, password_hash, avatar_path
             FROM user WHERE id = :id',
            ['id' => $id]
        )->fetch(\PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function emailExistsForAnotherUser(string $email, int $userId): bool {
        $email = mb_strtolower(trim($email));
        return (bool) $this->query(
            'SELECT 1 FROM user
             WHERE id != :id AND (email = :email OR pending_email = :email)
             LIMIT 1',
            ['email' => $email, 'id' => $userId]
        )->fetchColumn();
    }

    public function emailIsInUse(string $email): bool {
        $email = mb_strtolower(trim($email));
        return (bool) $this->query(
            'SELECT 1 FROM user
             WHERE email = :email OR pending_email = :email
             LIMIT 1',
            ['email' => $email]
        )->fetchColumn();
    }

    public function updatePersonalInfo(int $id, string $nom, string $prenom, string $email): bool {
        return $this->query(
            'UPDATE user SET nom = :nom, prenom = :prenom, email = :email WHERE id = :id',
            ['nom' => $nom, 'prenom' => $prenom, 'email' => $email, 'id' => $id]
        )->rowCount() > 0;
    }

    public function findByPendingEmail(string $email): ?array {
        $email = mb_strtolower(trim($email));
        $row = $this->query(
            'SELECT id, nom, prenom, email, email_verified_at, pending_email
             FROM user WHERE pending_email = :email LIMIT 1',
            ['email' => $email]
        )->fetch(\PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function setPendingEmail(int $id, string $email): bool {
        $email = mb_strtolower(trim($email));
        return $this->query(
            'UPDATE user SET pending_email = :pending_email WHERE id = :id',
            ['pending_email' => $email, 'id' => $id]
        )->rowCount() > 0;
    }

    public function updateAvatar(int $id, string $avatarPath): bool {
        return $this->query(
            'UPDATE user SET avatar_path = :avatar_path WHERE id = :id',
            ['avatar_path' => $avatarPath, 'id' => $id]
        )->rowCount() > 0;
    }

    public function all(): array {
        $sql = 'SELECT u.id, u.nom, u.prenom, u.email, u.role_id,
                   u.validated_at, u.actif, r.label AS role_label
                FROM user u
                LEFT JOIN user_role r ON r.id = u.role_id
                ORDER BY u.id DESC';

        return $this->query($sql)->fetchAll();
    }

    public function listPaginated(array $payload): array {
        $whereParts = [];
        $params = [];
        $index = 0;
        $search = trim((string) ($payload['q'] ?? ''));

        if ($search !== '') {
            foreach (['nom', 'prenom', 'email'] as $column) {
                $parameter = ':q_' . $column . '_' . (++$index);
                $whereParts[] = "u.{$column} LIKE {$parameter}";
                $params[$parameter] = '%' . $search . '%';
            }
            $whereParts = ['(' . implode(' OR ', $whereParts) . ')'];
        }

        $filters = is_array($payload['filters'] ?? null) ? $payload['filters'] : [];
        if (in_array($filters['status'] ?? null, ['active', 'inactive'], true)) {
            $whereParts[] = 'u.actif = :status';
            $params[':status'] = $filters['status'] === 'active' ? 1 : 0;
        }
        if ((int) ($filters['role_id'] ?? 0) > 0) {
            $whereParts[] = 'u.role_id = :role_id';
            $params[':role_id'] = (int) $filters['role_id'];
        }

        $whereSql = $whereParts === [] ? '' : 'WHERE ' . implode(' AND ', $whereParts);
        $countStmt = $this->db->prepare(
            "SELECT COUNT(*) AS total FROM user u {$whereSql}"
        );
        foreach ($params as $key => $value) {
            $countStmt->bindValue($key, $value, is_int($value) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();

        $limit = max(1, (int) ($payload['per_page'] ?? 15));
        $offset = max(0, (int) ($payload['offset'] ?? 0));
        $orderBy = $this->resolveOrderBy($payload);
        $stmt = $this->db->prepare(
            "SELECT u.id, u.nom, u.prenom, u.email, u.role_id, u.validated_at, u.actif,
                    r.label AS role_label
             FROM user u
             LEFT JOIN user_role r ON r.id = u.role_id
             {$whereSql}
             ORDER BY {$orderBy}
             LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, is_int($value) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(\PDO::FETCH_ASSOC),
            'total' => $total,
        ];
    }

    public function setActiveState(int $id, bool $active): string {
        $user = $this->find($id);
        if ($id <= 0 || $user === null) {
            return 'not_found';
        }
        if ((int) $user['actif'] === (int) $active) {
            return 'unchanged';
        }

        if (!$active && ($user['role_label'] ?? '') === 'Admin') {
            $stmt = $this->query(
                "SELECT COUNT(*)
                 FROM user u
                 INNER JOIN user_role r ON r.id = u.role_id
                 WHERE r.label = 'Admin' AND u.actif = 1 AND u.id != :id",
                ['id' => $id]
            );
            if ((int) $stmt->fetchColumn() === 0) {
                return 'last_admin';
            }
        }

        $stmt = $this->query(
            'UPDATE user SET actif = :actif WHERE id = :id AND actif != :actif',
            ['actif' => (int) $active, 'id' => $id]
        );

        return $stmt->rowCount() > 0 ? 'updated' : 'unchanged';
    }

    public function setRole(int $id, int $roleId): array {
        $user = $this->find($id);
        $role = (new UserRole($this->db))->find($roleId);
        if ($user === null) {
            return ['status' => 'not_found'];
        }
        if ($role === null) {
            return ['status' => 'invalid_role'];
        }
        if ((int) $user['role_id'] === $roleId) {
            return ['status' => 'unchanged'];
        }

        if (
            (int) $user['actif'] === 1
            && ($user['role_label'] ?? '') === 'Admin'
            && $role['label'] !== 'Admin'
        ) {
            $activeAdmins = (int) $this->query(
                "SELECT COUNT(*)
                 FROM user u
                 INNER JOIN user_role r ON r.id = u.role_id
                 WHERE r.label = 'Admin' AND u.actif = 1 AND u.id != :id",
                ['id' => $id]
            )->fetchColumn();
            if ($activeAdmins === 0) {
                return ['status' => 'last_admin'];
            }
        }

        $updated = $this->query(
            'UPDATE user SET role_id = :role_id WHERE id = :id AND role_id != :role_id',
            ['role_id' => $roleId, 'id' => $id]
        )->rowCount();
        if ($updated !== 1) {
            return ['status' => 'unchanged'];
        }

        return [
            'status' => 'updated',
            'old_role' => (string) $user['role_label'],
            'new_role' => (string) $role['label'],
        ];
    }

    protected function resolveOrderBy(array $payload): string {
        $sortKey = (string) ($payload['sort'] ?? 'id');
        $column = $this->allowedSorts[$sortKey] ?? 'u.id';
        $direction = strtolower((string) ($payload['dir'] ?? 'desc')) === 'asc' ? 'ASC' : 'DESC';

        if ($sortKey === 'id') {
            return "u.id {$direction}";
        }

        return "{$column} COLLATE NOCASE {$direction}, u.id DESC";
    }

    public function create(array $payload): int {
        $sql = 'INSERT INTO user (nom, prenom, email, password_hash, role_id, validated_at, email_verified_at, actif)
            VALUES (:nom, :prenom, :email, :password_hash, :role_id, :validated_at, :email_verified_at, :actif)';
        $this->query($sql, [
            'nom'           => $payload['nom'],
            'prenom'        => $payload['prenom'],
            'email'         => $payload['email'],
            'password_hash' => $payload['password_hash'],
            'role_id'       => $payload['role_id'] ?? 1,
            'validated_at'  => $payload['validated_at'] ?? null,
            'email_verified_at' => $payload['email_verified_at'] ?? null,
            'actif'         => $payload['actif'] ?? 0,
        ]);

        return $this->lastInsertId();
    }

    public function findActiveById(int $id): ?array {
        if ($id <= 0) {
            return null;
        }

        $sql = 'SELECT u.id, u.nom, u.prenom, u.email, u.avatar_path, u.role_id, u.actif, u.validated_at,
                   ur.label AS role_label
            FROM user u
            INNER JOIN user_role ur ON ur.id = u.role_id
            WHERE u.id = :id
              AND u.actif = 1
              AND u.email_verified_at IS NOT NULL
            LIMIT 1';

        $stmt = $this->query($sql, ['id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function updateProfile(array $payload): bool {
        $sql = 'UPDATE user
                SET nom = :nom, prenom = :prenom, email = :email, role_id = :role_id
                WHERE id = :id';

        return $this->query($sql, [
            'id'      => (int) $payload['id'],
            'nom'     => $payload['nom'],
            'prenom'  => $payload['prenom'],
            'email'   => $payload['email'],
            'role_id' => $payload['role_id'] ?? null,
        ])->rowCount() > 0;
    }

    public function updatePassword(array $payload): bool {
        return $this->query(
            'UPDATE user SET password_hash = :password_hash WHERE id = :id',
            [
                'id'            => (int) $payload['id'],
                'password_hash' => $payload['password_hash'],
            ]
        )->rowCount() > 0;
    }

    public function validateInput(array $payload, $password_only = false) {
        $errors = null;
        if ($password_only === false) {
            if (empty($payload['nom'])) {
                $errors['nom'] = 'Nom obligatoire.';
            }
            if (empty($payload['prenom'])) {
                $errors['prenom'] = 'Prenom obligatoire';
            }
            if (!filter_var($payload['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Email invalide';
            }
        }
        if (empty($payload['password']) || strlen($payload['password']) < 4) {
            $errors['password'] = 'Le mot de passe doit contenir 4 caracteres au moins';
        }
        if ($payload['confirm'] !== $payload['password']) {
            $errors['confirm'] = 'Les mots de passe ne correspondent pas';
            $errors['password'] = 'Les mots de passe ne correspondent pas';
        }
        return $errors;
    }

    public function getHomePage(int $userId) {
        $role = new UserRole();
        $u = $this->find($userId);
        return $role->find($u['role_id'])['home_page'];
    }
}
