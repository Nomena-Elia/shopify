<?php

declare(strict_types=1);

namespace app\models;

class HistoriquePrixProduit extends BaseModel {
    public function create(array $payload): int {
        if (!empty($payload['date_changement'])) {
            $this->query(
                'INSERT INTO historique_prix_produit (produit_id, date_changement, prix_ancien)
                 VALUES (:produit_id, :date_changement, :prix_ancien)',
                [
                    'produit_id'      => (int) $payload['produit_id'],
                    'date_changement' => $payload['date_changement'],
                    'prix_ancien'     => (float) $payload['prix_ancien'],
                ]
            );
        } else {
            $this->query(
                'INSERT INTO historique_prix_produit (produit_id, prix_ancien)
                 VALUES (:produit_id, :prix_ancien)',
                [
                    'produit_id'  => (int) $payload['produit_id'],
                    'prix_ancien' => (float) $payload['prix_ancien'],
                ]
            );
        }

        return $this->lastInsertId();
    }

    public function byProduct(int $produitId): array {
        return $this->query(
            'SELECT id, produit_id, date_changement, prix_ancien
             FROM historique_prix_produit
             WHERE produit_id = :produit_id
             ORDER BY id DESC',
            ['produit_id' => $produitId]
        )->fetchAll();
    }
}