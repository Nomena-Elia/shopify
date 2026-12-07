<?php

declare(strict_types=1);

namespace app\models;

class Client extends BaseModel {
    public function all(): array {
        return $this->query('SELECT id, nom, prenom, email FROM client ORDER BY id DESC')->fetchAll();
    }

    public function find(int $id): ?array {
        $row = $this->query(
            'SELECT id, nom, prenom, email FROM client WHERE id = :id',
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

    public function create(array $payload): int {
        $this->query(
            'INSERT INTO client (nom, prenom, email) VALUES (:nom, :prenom, :email)',
            [
                'nom'    => $payload['nom'],
                'prenom' => $payload['prenom'],
                'email'  => $payload['email'],
            ]
        );

        return $this->lastInsertId();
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

    public function delete(int $id): bool {
        return $this->query('DELETE FROM client WHERE id = :id', ['id' => $id])->rowCount() > 0;
    }
}
