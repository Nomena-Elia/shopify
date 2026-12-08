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
        $this->db->beginTransaction();
        try {
            $used = $this->query(
                'SELECT COUNT(*) FROM commande_details WHERE produit_id = :id',
                ['id' => $id]
            )->fetchColumn();
            if ((int) $used > 0) {
                throw new \RuntimeException('Produit utilisé dans une commande.');
            }
            $this->query('DELETE FROM categorie_produit WHERE produit_id = :id', ['id' => $id]);
            $this->query('DELETE FROM historique_prix_produit WHERE produit_id = :id', ['id' => $id]);
            $deleted = $this->query('DELETE FROM produit WHERE id = :id', ['id' => $id])->rowCount() > 0;
            $this->db->commit();
            return $deleted;
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public static function normalizeInput($data): array {
        $label = is_array($data) ? ($data['label'] ?? '') : ($data->label ?? '');
        $prix = is_array($data) ? ($data['prix'] ?? '') : ($data->prix ?? '');
        return ['label' => trim((string) $label), 'prix' => trim((string) $prix)];
    }

    public function validateInput(array $payload): array {
        $errors = [];
        $label = trim((string) ($payload['label'] ?? ''));
        $prix = $payload['prix'] ?? '';
        if ($label === '') {
            $errors['label'] = 'Le nom du produit est obligatoire.';
        } elseif (mb_strlen($label) > 255) {
            $errors['label'] = 'Le nom ne doit pas dépasser 255 caractères.';
        }
        if ($prix === '' || !is_numeric($prix) || !is_finite((float) $prix) || (float) $prix < 0) {
            $errors['prix'] = 'Saisissez un prix valide supérieur ou égal à 0.';
        }
        return $errors;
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
