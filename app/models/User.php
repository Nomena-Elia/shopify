<?php

declare(strict_types=1);

namespace app\models;

class User extends BaseModel {
    public function find(int $id): ?array {
        $sql = 'SELECT u.id, u.nom, u.prenom, u.email, u.role_id, r.label AS role_label
                FROM user u
                LEFT JOIN user_role r ON r.id = u.role_id
                WHERE u.id = :id';
        $row = $this->query($sql, ['id' => $id])->fetch();

        return $row ?: null;
    }

    public function findByEmail(string $email): ?array {
        $sql = 'SELECT u.id, u.nom, u.prenom, u.email, u.password_hash, u.role_id, r.label AS role_label
                FROM user u
                LEFT JOIN user_role r ON r.id = u.role_id
                WHERE u.email = :email';
        $row = $this->query($sql, ['email' => $email])->fetch();

        return $row ?: null;
    }

    public function all(): array {
        $sql = 'SELECT u.id, u.nom, u.prenom, u.email, u.role_id, r.label AS role_label
                FROM user u
                LEFT JOIN user_role r ON r.id = u.role_id
                ORDER BY u.id DESC';

        return $this->query($sql)->fetchAll();
    }

    public function create(array $payload): int {
        $sql = 'INSERT INTO user (nom, prenom, email, password_hash, role_id)
                VALUES (:nom, :prenom, :email, :password_hash, :role_id)';
        $this->query($sql, [
            'nom'           => $payload['nom'],
            'prenom'        => $payload['prenom'],
            'email'         => $payload['email'],
            'password_hash' => $payload['password_hash'],
            'role_id'       => $payload['role_id'] ?? null,
        ]);

        return $this->lastInsertId();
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
}