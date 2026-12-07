<?php

declare(strict_types=1);

namespace app\models;

class Session extends BaseModel {

    private $SESSION_MAX_DURATION = 86400;

    public function duration() {
        return $this->SESSION_MAX_DURATION;
    }

    public function create(array $payload): int {
        $sql = 'INSERT INTO session (user_id, duration, last_active_at)
                VALUES (:user_id, :duration, :last_active_at)';
        $this->query($sql, [
            'user_id'        => $payload['user_id'] ?? null,
            'duration'     => $payload['duration'] ?? null,
            'last_active_at' => $payload['last_active_at'] ?? null,
        ]);

        return $this->lastInsertId();
    }

    public function find(int $id): ?array {
        $row = $this->query(
            'SELECT id, user_id, duration, created_at, last_active_at FROM session WHERE id = :id',
            ['id' => $id]
        )->fetch();

        return $row ?: null;
    }

    public function touch(array $payload): bool {
        return $this->query(
            'UPDATE session SET last_active_at = :last_active_at WHERE id = :id',
            [
                'id'             => (int) $payload['id'],
                'last_active_at' => $payload['last_active_at'],
            ]
        )->rowCount() > 0;
    }

    public function delete(int $id): bool {
        return $this->query('DELETE FROM session WHERE id = :id', ['id' => $id])->rowCount() > 0;
    }

    public function deleteExpired(string $nowUtc): int {
        return $this->query(
            'DELETE FROM session WHERE duration IS NOT NULL AND duration <= :now',
            ['now' => $nowUtc]
        )->rowCount();
    }
}