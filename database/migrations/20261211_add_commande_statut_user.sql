ALTER TABLE commande_statut ADD COLUMN user_id INTEGER REFERENCES user(id);
