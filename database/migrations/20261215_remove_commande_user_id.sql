UPDATE commande_statut AS initial_change
SET user_id = (
    SELECT c.user_id
    FROM commande c
    WHERE c.id = initial_change.commande_id
)
WHERE initial_change.id = (
    SELECT MIN(first_change.id)
    FROM commande_statut first_change
    WHERE first_change.commande_id = initial_change.commande_id
)
  AND initial_change.user_id IS NULL;

DROP INDEX IF EXISTS idx_commande_user;
ALTER TABLE commande DROP COLUMN user_id;
