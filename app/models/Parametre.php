<?php

declare(strict_types=1);

namespace app\models;

class Parametre extends BaseModel {
    public function getInt(string $key, int $default = 0): int {
        $value = $this->query(
            'SELECT valeur FROM parametre WHERE cle = :cle',
            ['cle' => $key]
        )->fetchColumn();
        if ($value === false || filter_var($value, FILTER_VALIDATE_INT) === false) {
            return $default;
        }
        return max(0, (int) $value);
    }

    public function setInt(string $key, int $value): void {
        $this->query(
            'INSERT INTO parametre (cle, valeur) VALUES (:cle, :valeur)
             ON CONFLICT(cle) DO UPDATE SET valeur = excluded.valeur',
            ['cle' => $key, 'valeur' => (string) $value]
        );
    }
}
