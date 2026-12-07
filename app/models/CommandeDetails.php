<?php

declare(strict_types=1);

namespace app\models;

class CommandeDetails extends BaseModel {
    public function find(int $id): ?array {
        $row = $this->query(
            'SELECT id, commande_id, produit_id, quantite, prix FROM commande_details WHERE id = :id',
            ['id' => $id]
        )->fetch();

        return $row ?: null;
    }

    public function byCommande(int $commandeId): array {
        $sql = 'SELECT cd.id, cd.commande_id, cd.produit_id, cd.quantite, cd.prix,
                       p.label AS produit_label
                FROM commande_details cd
                INNER JOIN produit p ON p.id = cd.produit_id
                WHERE cd.commande_id = :commande_id
                ORDER BY cd.id ASC';

        return $this->query($sql, ['commande_id' => $commandeId])->fetchAll();
    }

    public function create(array $payload): int {
        $this->query(
            'INSERT INTO commande_details (commande_id, produit_id, quantite, prix)
             VALUES (:commande_id, :produit_id, :quantite, :prix)',
            [
                'commande_id' => (int) $payload['commande_id'],
                'produit_id'  => (int) $payload['produit_id'],
                'quantite'    => (int) $payload['quantite'],
                'prix'        => (float) $payload['prix'],
            ]
        );

        return $this->lastInsertId();
    }

    public function update(array $payload): bool {
        return $this->query(
            'UPDATE commande_details SET quantite = :quantite, prix = :prix WHERE id = :id',
            [
                'id'       => (int) $payload['id'],
                'quantite' => (int) $payload['quantite'],
                'prix'     => (float) $payload['prix'],
            ]
        )->rowCount() > 0;
    }

    public function delete(int $id): bool {
        return $this->query('DELETE FROM commande_details WHERE id = :id', ['id' => $id])->rowCount() > 0;
    }
}
