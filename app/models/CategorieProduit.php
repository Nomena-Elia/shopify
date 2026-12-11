<?php

declare(strict_types=1);

namespace app\models;

class CategorieProduit extends BaseModel {
    public function attach(array $payload): int {
        $this->query(
            'INSERT INTO categorie_produit (categorie_id, produit_id) VALUES (:categorie_id, :produit_id)',
            [
                'categorie_id' => (int) $payload['categorie_id'],
                'produit_id'   => (int) $payload['produit_id'],
            ]
        );

        return $this->lastInsertId();
    }

    public function detach(array $payload): bool {
        return $this->query(
            'DELETE FROM categorie_produit WHERE categorie_id = :categorie_id AND produit_id = :produit_id',
            [
                'categorie_id' => (int) $payload['categorie_id'],
                'produit_id'   => (int) $payload['produit_id'],
            ]
        )->rowCount() > 0;
    }

    public function productsByCategory(int $categorieId): array {
        $sql = 'SELECT p.id, p.label, p.prix
                FROM produit p
                INNER JOIN categorie_produit cp ON cp.produit_id = p.id
                WHERE cp.categorie_id = :categorie_id AND p.deleted_at IS NULL
                ORDER BY p.label ASC';

        return $this->query($sql, ['categorie_id' => $categorieId])->fetchAll();
    }
}
