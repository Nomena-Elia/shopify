<?php

    namespace app\models;

use Flight;

    class Jeton extends BaseModel {

        public static int $EXPIRATION_DURATION = 10;

        public function findLastUserCode(int $user_id) {
            // $hashed = hash_hmac('sha256', $code, Flight::get('secret'));
            $query = "SELECT * FROM jeton WHERE user_id = :user_id
            AND expires_at > CURRENT_TIMESTAMP
            AND used_at IS NULL 
            ORDER BY created_at DESC
            LIMIT 1";
            $row = $this->query($query, ['user_id' => $user_id])->fetch();
            return $row ?: null;
        }

        public function create(array $payload) {
            $query = "INSERT INTO jeton (code_hash, expires_at, user_id)
            VALUES (:code_hash, :expires_at, :user_id)";
            return $this->query($query, [
                'code_hash' => (string) $payload['code_hash'],
                'expires_at' => (string) $payload['expires_at'],
                'user_id' => (int) $payload['user_id']
            ])->rowCount() > 0;
        }

        public function validCode(int $user_id, string $rawCode) {
            // $error = null;
            $found = $this->findLastUserCode($user_id);
            if($found === null) {
                return null;
            }
            $hashed = hash_hmac('sha256', $rawCode, Flight::get('secret'));
            if(!hash_equals($found['code_hash'], $hashed)) {
                return null;
            }
            return $found['id'];
        }

        public function use(int $id) {
            $query = "UPDATE jeton SET used_at = :used_at WHERE id = :id";
            return $this->query($query, [
                'id' => $id,
                'used_at' => date('Y-m-d H:i:s')
            ])->rowCount() > 0;
        }

        public function invalidateAll(int $userId) {
            $query = "UPDATE jeton SET expires_at = CURRENT_TIMESTAMP WHERE user_id = :user_id AND used_at IS NULL";
            return $this->query($query, [
                'user_id' => $userId
            ])->rowCount() > 1;
        }
    }

?>