<?php

declare(strict_types=1);

namespace app\models;

class EmailVerificationToken extends BaseModel {

    public const EXPIRATION_HOURS = 24;

    public function create(int $userId, string $email, string $tokenHash, string $expiresAt): bool {
        return $this->query(
            'INSERT INTO email_verification_token (user_id, target_email, token_hash, expires_at)
             VALUES (:user_id, :target_email, :token_hash, :expires_at)',
            [
                'user_id' => $userId,
                'target_email' => mb_strtolower(trim($email)),
                'token_hash' => $tokenHash,
                'expires_at' => $expiresAt,
            ]
        )->rowCount() === 1;
    }

    public function invalidateAll(int $userId): void {
        $this->query(
            'UPDATE email_verification_token SET used_at = CURRENT_TIMESTAMP
             WHERE user_id = :user_id AND used_at IS NULL',
            ['user_id' => $userId]
        );
    }

    public function findValid(string $token): ?array {
        if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            return null;
        }

        $row = $this->query(
            'SELECT id, user_id, target_email FROM email_verification_token
             WHERE token_hash = :token_hash
               AND expires_at > CURRENT_TIMESTAMP
               AND used_at IS NULL
             LIMIT 1',
            ['token_hash' => hash('sha256', $token)]
        )->fetch();

        return $row ?: null;
    }

    public function confirm(string $token): bool {
        $this->db->beginTransaction();

        try {
            $verificationToken = $this->findValid($token);
            if ($verificationToken === null) {
                $this->db->rollBack();
                return false;
            }

            $updatedUser = $this->query(
                'UPDATE user
                 SET email = COALESCE(pending_email, email),
                     pending_email = NULL,
                     email_verified_at = COALESCE(email_verified_at, CURRENT_TIMESTAMP)
                 WHERE id = :user_id
                   AND (
                       (pending_email IS NULL AND email = :target_email)
                       OR pending_email = :target_email
                   )',
                [
                    'user_id' => (int) $verificationToken['user_id'],
                    'target_email' => (string) $verificationToken['target_email'],
                ]
            )->rowCount();
            if ($updatedUser !== 1) {
                $this->db->rollBack();
                return false;
            }

            $usedToken = $this->query(
                'UPDATE email_verification_token SET used_at = CURRENT_TIMESTAMP
                 WHERE id = :id AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP',
                ['id' => (int) $verificationToken['id']]
            )->rowCount();
            if ($usedToken !== 1) {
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
