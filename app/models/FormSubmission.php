<?php

declare(strict_types=1);

namespace app\models;

class FormSubmission extends BaseModel {
    public function findResult(string $token, ?int $userId): ?string {
        if (!preg_match('/^[a-f0-9]{32}$/', $token)) return null;
        $row = $this->query(
            'SELECT result_path FROM form_submission WHERE token = :token AND user_id IS :user_id',
            ['token' => $token, 'user_id' => $userId]
        )->fetch(\PDO::FETCH_ASSOC);
        return $row ? (string) $row['result_path'] : null;
    }

    public function record(string $token, ?int $userId, string $resultPath): void {
        if (!preg_match('/^[a-f0-9]{32}$/', $token)) return;
        $this->query(
            'INSERT INTO form_submission (token, user_id, result_path) VALUES (:token, :user_id, :result_path)',
            ['token' => $token, 'user_id' => $userId, 'result_path' => $resultPath]
        );
    }
}
