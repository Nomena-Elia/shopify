<?php

declare(strict_types=1);

namespace app\models;

class CommandeStatut extends BaseModel {
    public function create(int $commandeId, int $statutId, ?int $userId = null, ?int $ancienStatutId = null): int {
        $this->query(
            'INSERT INTO commande_statut (commande_id, ancien_statut_id, statut_id, user_id)
             VALUES (:commande_id, :ancien_statut_id, :statut_id, :user_id)',
            [
                'commande_id' => $commandeId,
                'ancien_statut_id' => $ancienStatutId,
                'statut_id' => $statutId,
                'user_id' => $userId,
            ]
        );

        return $this->lastInsertId();
    }

    public function byCommande(int $commandeId): array {
        return $this->query(
            'SELECT cs.id, cs.commande_id, cs.ancien_statut_id, cs.statut_id, cs.user_id, cs.date_changement,
                    old_status.code AS ancien_statut_code, old_status.label AS ancien_statut_label,
                    s.code AS statut_code, s.label AS statut_label,
                    u.prenom AS user_prenom, u.nom AS user_nom
             FROM commande_statut cs
             INNER JOIN statut s ON s.id = cs.statut_id
             LEFT JOIN statut old_status ON old_status.id = cs.ancien_statut_id
             LEFT JOIN user u ON u.id = cs.user_id
             WHERE cs.commande_id = :commande_id
             ORDER BY cs.date_changement DESC, cs.id DESC',
            ['commande_id' => $commandeId]
        )->fetchAll(\PDO::FETCH_ASSOC);
    }
}
