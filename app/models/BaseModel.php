<?php

declare(strict_types=1);

namespace app\models;

use Flight;

use PDO;
use PDOStatement;

abstract class BaseModel {
    protected PDO $db;
    protected $allowedSorts = [];

    public function __construct(PDO $db = null) {
        if (!$db) {
            $db = Flight::db();
        }
        $this->db = $db;
    }

    protected function query(string $sql, array $params = []): PDOStatement {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    protected function lastInsertId(): int {
        return (int) $this->db->lastInsertId();
    }

    protected function buildCriteria(array $payload): array {
        return [];
    }
    protected function paginateQuery(array $payload): array {
        return [];
    }

    protected function resolveOrderBy(array $payload): string {
        $allowedSorts = $this->allowedSorts;
        $sortKey = (string) ($payload['sort'] ?? 'id');
        $column = $allowedSorts[$sortKey] ?? 'id';

        $dir = strtolower((string) ($payload['dir'] ?? 'desc'));
        $direction = $dir === 'asc' ? 'ASC' : 'DESC';

        if ($column === 'id') {
            return "id {$direction}";
        }

        return "{$column} COLLATE NOCASE {$direction}, id DESC";
    }
}
