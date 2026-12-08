ALTER TABLE commande ADD COLUMN user_id INTEGER REFERENCES user(id);

UPDATE commande
SET user_id = (SELECT MIN(id) FROM user)
WHERE user_id IS NULL;

CREATE INDEX IF NOT EXISTS idx_commande_user ON commande (user_id);
