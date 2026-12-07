<?php

declare(strict_types=1);

namespace app\models;

class User extends BaseModel {
    public function find(int $id): ?array {
        $sql = 'SELECT u.id, u.nom, u.prenom, u.email, u.role_id, u.validated_at, u.actif, r.label AS role_label
                FROM user u
                LEFT JOIN user_role r ON r.id = u.role_id
                WHERE u.id = :id';
        $row = $this->query($sql, ['id' => $id])->fetch();

        return $row ?: null;
    }

    public function findByEmail(string $email): ?array {
        $sql = 'SELECT u.id, u.nom, u.prenom, u.email, u.password_hash, u.role_id,
                   u.validated_at, u.actif, r.label AS role_label
                FROM user u
                LEFT JOIN user_role r ON r.id = u.role_id
                WHERE u.email = :email';
        $row = $this->query($sql, ['email' => $email])->fetch();

        return $row ?: null;
    }

    public function all(): array {
        $sql = 'SELECT u.id, u.nom, u.prenom, u.email, u.role_id,
                   u.validated_at, u.actif, r.label AS role_label
                FROM user u
                LEFT JOIN user_role r ON r.id = u.role_id
                ORDER BY u.id DESC';

        return $this->query($sql)->fetchAll();
    }

    public function create(array $payload): int {
        $sql = 'INSERT INTO user (nom, prenom, email, password_hash, role_id, validated_at, actif)
            VALUES (:nom, :prenom, :email, :password_hash, :role_id, :validated_at, :actif)';
        $this->query($sql, [
            'nom'           => $payload['nom'],
            'prenom'        => $payload['prenom'],
            'email'         => $payload['email'],
            'password_hash' => $payload['password_hash'],
            // 'role_id'       => $payload['role_id'] ?? 1,
            // 'validated_at'  => $payload['validated_at'] ?? null,
            // 'actif'         => $payload['actif'] ?? 0,
        ]);

        return $this->lastInsertId();
    }

    public function findActiveById(int $id): ?array {
        if ($id <= 0) {
            return null;
        }

        $sql = 'SELECT u.id, u.nom, u.prenom, u.email, u.role_id, u.actif, u.validated_at,
                   ur.label AS role_label
            FROM user u
            INNER JOIN user_role ur ON ur.id = u.role_id
            WHERE u.id = :id
              AND u.actif = 1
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

    public function validateInput(array $payload) {
        $errors = null;
        if (empty($payload['nom'])) {
            $errors['nom'] = 'Nom obligatoire.';
        }
        if (empty($payload['prenom'])) {
            $errors['prenom'] = 'Prenom obligatoire';
        }
        if (!filter_var($payload['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email invalide';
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
