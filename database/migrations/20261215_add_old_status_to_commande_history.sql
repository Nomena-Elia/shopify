ALTER TABLE commande_statut ADD COLUMN ancien_statut_id INTEGER REFERENCES statut(id);

UPDATE commande_statut AS current_change
SET ancien_statut_id = (
    SELECT previous_change.statut_id
    FROM commande_statut AS previous_change
    WHERE previous_change.commande_id = current_change.commande_id
      AND (
          previous_change.date_changement < current_change.date_changement
          OR (previous_change.date_changement = current_change.date_changement AND previous_change.id < current_change.id)
      )
    ORDER BY previous_change.date_changement DESC, previous_change.id DESC
    LIMIT 1
);
