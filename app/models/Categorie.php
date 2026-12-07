<?php

declare(strict_types=1);

namespace app\models;

class Categorie extends BaseModel {
    public function all(): array {
        return $this->query('SELECT id, label FROM categorie ORDER BY label ASC')->fetchAll();
    }

    public function find(int $id): ?array {
        $row = $this->query('SELECT id, label FROM categorie WHERE id = :id', ['id' => $id])->fetch();

        return $row ?: null;
    }

    public function create(array $payload): int {
        $this->query('INSERT INTO categorie (label) VALUES (:label)', [
            'label' => $payload['label'] ?? null,
        ]);

        return $this->lastInsertId();
    }

    public function update(array $payload): bool {
        return $this->query(
            'UPDATE categorie SET label = :label WHERE id = :id',
            [
                'id'    => (int) $payload['id'],
                'label' => $payload['label'] ?? null,
            ]
        )->rowCount() > 0;
    }

    public function delete(int $id): bool {
        return $this->query('DELETE FROM categorie WHERE id = :id', ['id' => $id])->rowCount() > 0;
    }
}