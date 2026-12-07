<?php

declare(strict_types=1);

namespace app\models;
use Flight;

use PDO;
use PDOStatement;

abstract class BaseModel
{
    protected PDO $db;

    public function __construct(PDO $db = null)
    {
        if(!$db) {
            $db = Flight::db();
        }
        $this->db = $db;
    }

    protected function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    protected function lastInsertId(): int
    {
        return (int) $this->db->lastInsertId();
    }
}