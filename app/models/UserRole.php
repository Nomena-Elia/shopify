<?php

declare(strict_types=1);

namespace app\models;

class UserRole extends BaseModel {
    public function all(): array {
        return $this->query('SELECT id, label FROM user_role ORDER BY id ASC')->fetchAll();
    }

    public function find(int $id): ?array {
        $row = $this->query('SELECT id, label, home_page FROM user_role WHERE id = :id', ['id' => $id])->fetch();

        return $row ?: null;
    }

    public function create(string $label): int {
        $this->query('INSERT INTO user_role (label) VALUES (:label)', ['label' => $label]);

        return $this->lastInsertId();
    }
}