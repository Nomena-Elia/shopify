<?php

declare(strict_types=1);

namespace app\models;

class Commande extends BaseModel {
    public function all(): array {
        $sql = 'SELECT c.id, c.client_id, c.date_commande, cl.nom, cl.prenom, cl.email,
                       COUNT(cd.id) AS nombre_lignes, COALESCE(SUM(cd.quantite * cd.prix), 0) AS total
                FROM commande c
                INNER JOIN client cl ON cl.id = c.client_id
                LEFT JOIN commande_details cd ON cd.commande_id = c.id
                GROUP BY c.id
                ORDER BY c.date_commande DESC, c.id DESC';

        return $this->query($sql)->fetchAll();
    }

    public function find(int $id): ?array {
        $row = $this->query(
            'SELECT c.id, c.client_id, c.date_commande, cl.nom, cl.prenom
             FROM commande c INNER JOIN client cl ON cl.id = c.client_id WHERE c.id = :id',
            ['id' => $id]
        )->fetch();

        return $row ?: null;
    }

    public function byClient(int $clientId): array {
        return $this->query(
            'SELECT id, client_id, date_commande FROM commande WHERE client_id = :client_id ORDER BY date_commande DESC, id DESC',
            ['client_id' => $clientId]
        )->fetchAll();
    }

    public function create(array $payload): int {
        if (array_key_exists('date_commande', $payload)) {
            $this->query(
                'INSERT INTO commande (client_id, date_commande) VALUES (:client_id, :date_commande)',
                [
                    'client_id'     => (int) $payload['client_id'],
                    'date_commande' => $payload['date_commande'],
                ]
            );
        } else {
            $this->query(
                'INSERT INTO commande (client_id) VALUES (:client_id)',
                ['client_id' => (int) $payload['client_id']]
            );
        }

        return $this->lastInsertId();
    }

    public function createWithDetails(array $payload, array $lines): int {
        $this->db->beginTransaction();
        try {
            $this->query(
                'INSERT INTO commande (client_id, date_commande) VALUES (:client_id, :date_commande)',
                ['client_id' => (int) $payload['client_id'], 'date_commande' => $payload['date_commande']]
            );
            $commandeId = $this->lastInsertId();
            $this->insertLines($commandeId, $lines);
            $this->db->commit();
            return $commandeId;
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function updateWithDetails(array $payload, array $lines): bool {
        $this->db->beginTransaction();
        try {
            $updated = $this->query(
                'UPDATE commande SET client_id = :client_id, date_commande = :date_commande WHERE id = :id',
                [
                    'id' => (int) $payload['id'],
                    'client_id' => (int) $payload['client_id'],
                    'date_commande' => $payload['date_commande'],
                ]
            )->rowCount() > 0;
            if (!$updated && $this->find((int) $payload['id']) === null) {
                $this->db->rollBack();
                return false;
            }
            $this->query('DELETE FROM commande_details WHERE commande_id = :id', ['id' => (int) $payload['id']]);
            $this->insertLines((int) $payload['id'], $lines);
            $this->db->commit();
            return true;
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    private function insertLines(int $commandeId, array $lines): void {
        foreach ($lines as $line) {
            $this->query(
                'INSERT INTO commande_details (commande_id, produit_id, quantite, prix)
                 VALUES (:commande_id, :produit_id, :quantite, :prix)',
                [
                    'commande_id' => $commandeId,
                    'produit_id' => (int) $line['produit_id'],
                    'quantite' => (int) $line['quantite'],
                    'prix' => (float) $line['prix'],
                ]
            );
        }
    }

    public function delete(int $id): bool {
        $this->db->beginTransaction();
        try {
            $this->query('DELETE FROM commande_details WHERE commande_id = :id', ['id' => $id]);
            $deleted = $this->query('DELETE FROM commande WHERE id = :id', ['id' => $id])->rowCount() > 0;
            $this->db->commit();
            return $deleted;
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }
}
