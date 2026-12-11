<?php

namespace app\models;

class Jeton extends BaseModel {

    public static int $EXPIRATION_DURATION = 10;

    public function findValidToken(string $token): ?array {
        if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            return null;
        }

        $tokenHash = hash('sha256', $token);
        $row = $this->query(
            'SELECT id, user_id FROM jeton
             WHERE token_hash = :token_hash
               AND expires_at > CURRENT_TIMESTAMP
               AND used_at IS NULL
             LIMIT 1',
            ['token_hash' => $tokenHash]
        )->fetch();

        return $row ?: null;
    }

    public function create(array $payload): bool {
        return $this->query(
            'INSERT INTO jeton (token_hash, expires_at, user_id)
             VALUES (:token_hash, :expires_at, :user_id)',
            [
                'token_hash' => (string) $payload['token_hash'],
                'expires_at' => (string) $payload['expires_at'],
                'user_id' => (int) $payload['user_id'],
            ]
        )->rowCount() > 0;
    }

    public function invalidateAll(int $userId): void {
        $this->query(
            'UPDATE jeton SET used_at = CURRENT_TIMESTAMP
             WHERE user_id = :user_id AND used_at IS NULL',
            ['user_id' => $userId]
        );
    }

    public function resetPassword(string $token, string $passwordHash): bool {
        $this->db->beginTransaction();

        try {
            $validToken = $this->findValidToken($token);
            if ($validToken === null) {
                $this->db->rollBack();
                return false;
            }

            $updatedUser = $this->query(
                'UPDATE user SET password_hash = :password_hash WHERE id = :user_id',
                [
                    'password_hash' => $passwordHash,
                    'user_id' => (int) $validToken['user_id'],
                ]
            )->rowCount();
            if ($updatedUser !== 1) {
                $this->db->rollBack();
                return false;
            }
            $used = $this->query(
                'UPDATE jeton SET used_at = CURRENT_TIMESTAMP
                 WHERE id = :id AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP',
                ['id' => (int) $validToken['id']]
            )->rowCount();

            if ($used !== 1) {
                $this->db->rollBack();
                return false;
            }

            $this->db->commit();
            return true;
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }
}
