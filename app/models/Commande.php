<?php

declare(strict_types=1);

namespace app\models;

class Commande extends BaseModel {
    public function all(): array {
        $sql = 'SELECT c.id, c.client_id, c.date_commande, cl.nom, cl.prenom, cl.email
                FROM commande c
                INNER JOIN client cl ON cl.id = c.client_id
                ORDER BY c.date_commande DESC, c.id DESC';

        return $this->query($sql)->fetchAll();
    }

    public function find(int $id): ?array {
        $row = $this->query(
            'SELECT id, client_id, date_commande FROM commande WHERE id = :id',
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

    public function delete(int $id): bool {
        return $this->query('DELETE FROM commande WHERE id = :id', ['id' => $id])->rowCount() > 0;
    }
}
