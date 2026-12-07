<?php

declare(strict_types=1);

namespace app\models;

class Produit extends BaseModel {
    public function all(): array {
        return $this->query('SELECT id, label, prix FROM produit ORDER BY id DESC')->fetchAll();
    }

    public function find(int $id): ?array {
        $row = $this->query('SELECT id, label, prix FROM produit WHERE id = :id', ['id' => $id])->fetch();

        return $row ?: null;
    }

    public function create(array $payload): int {
        $this->query(
            'INSERT INTO produit (label, prix) VALUES (:label, :prix)',
            [
                'label' => $payload['label'],
                'prix'  => (float) $payload['prix'],
            ]
        );

        return $this->lastInsertId();
    }

    public function update(array $payload): bool {
        return $this->query(
            'UPDATE produit SET label = :label, prix = :prix WHERE id = :id',
            [
                'id'    => (int) $payload['id'],
                'label' => $payload['label'],
                'prix'  => (float) $payload['prix'],
            ]
        )->rowCount() > 0;
    }

    public function delete(int $id): bool {
        return $this->query('DELETE FROM produit WHERE id = :id', ['id' => $id])->rowCount() > 0;
    }

    public function getCategories(int $produitId): array {
        $sql = 'SELECT c.id, c.label
                FROM categorie c
                INNER JOIN categorie_produit cp ON cp.categorie_id = c.id
                WHERE cp.produit_id = :produit_id
                ORDER BY c.label ASC';

        return $this->query($sql, ['produit_id' => $produitId])->fetchAll();
    }

    public function getPriceHistory(int $produitId): array {
        $sql = 'SELECT id, produit_id, date_changement, prix_ancien
                FROM historique_prix_produit
                WHERE produit_id = :produit_id
                ORDER BY id DESC';

        return $this->query($sql, ['produit_id' => $produitId])->fetchAll();
    }
}