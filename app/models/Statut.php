<?php

declare(strict_types=1);

namespace app\models;

class Statut extends BaseModel {
    public function all(): array {
        return $this->query('SELECT id, code, label FROM statut ORDER BY id ASC')
            ->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array {
        $row = $this->query(
            'SELECT id, code, label FROM statut WHERE id = :id',
            ['id' => $id]
        )->fetch(\PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function findByCode(string $code): ?array {
        $row = $this->query(
            'SELECT id, code, label FROM statut WHERE code = :code',
            ['code' => $code]
        )->fetch(\PDO::FETCH_ASSOC);

        return $row ?: null;
    }
}
