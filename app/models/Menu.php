<?php

declare(strict_types=1);

namespace app\models;

class Menu extends BaseModel {
    public function all(): array {
        return $this->query(
            'SELECT id, label, href, rang, niveau, parent_id FROM menu ORDER BY niveau ASC, rang ASC, id ASC'
        )->fetchAll();
    }

    public function find(int $id): ?array {
        $row = $this->query(
            'SELECT id, label, href, rang, niveau, parent_id FROM menu WHERE id = :id',
            ['id' => $id]
        )->fetch();

        return $row ?: null;
    }

    public function children(int $parentId): array {
        return $this->query(
            'SELECT id, label, href, rang, niveau, parent_id FROM menu WHERE parent_id = :parent_id ORDER BY rang ASC, id ASC',
            ['parent_id' => $parentId]
        )->fetchAll();
    }

    public function create(array $payload): int {
        $this->query(
            'INSERT INTO menu (label, href, rang, niveau, parent_id)
             VALUES (:label, :href, :rang, :niveau, :parent_id)',
            [
                'label'     => $payload['label'],
                'href'      => $payload['href'] ?? null,
                'rang'      => (int) $payload['rang'],
                'niveau'    => (int) $payload['niveau'],
                'parent_id' => isset($payload['parent_id']) ? (int) $payload['parent_id'] : null,
            ]
        );

        return $this->lastInsertId();
    }

    public function update(array $payload): bool {
        return $this->query(
            'UPDATE menu SET label = :label, href = :href, rang = :rang, niveau = :niveau, parent_id = :parent_id
             WHERE id = :id',
            [
                'id'        => (int) $payload['id'],
                'label'     => $payload['label'],
                'href'      => $payload['href'] ?? null,
                'rang'      => (int) $payload['rang'],
                'niveau'    => (int) $payload['niveau'],
                'parent_id' => isset($payload['parent_id']) ? (int) $payload['parent_id'] : null,
            ]
        )->rowCount() > 0;
    }

    public function delete(int $id): bool {
        return $this->query('DELETE FROM menu WHERE id = :id', ['id' => $id])->rowCount() > 0;
    }
}
