CREATE TABLE statut (
    id INTEGER PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    label VARCHAR(100) NOT NULL
);

INSERT INTO statut (id, code, label) VALUES
    (1, 'draft', 'En attente'),
    (2, 'validated', 'Validée'),
    (3, 'delivered', 'Livrée'),
    (4, 'cancelled', 'Annulée');

ALTER TABLE commande ADD COLUMN statut_id INTEGER REFERENCES statut(id);

UPDATE commande SET statut_id = 1 WHERE statut_id IS NULL;

CREATE TABLE commande_statut (
    id INTEGER PRIMARY KEY,
    commande_id INTEGER NOT NULL,
    statut_id INTEGER NOT NULL,
    date_changement TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
    user_id INTEGER,
    FOREIGN KEY (commande_id) REFERENCES commande(id) ON DELETE CASCADE,
    FOREIGN KEY (statut_id) REFERENCES statut(id),
    FOREIGN KEY (user_id) REFERENCES user(id)
);

INSERT INTO commande_statut (commande_id, statut_id)
SELECT id, statut_id FROM commande;

CREATE INDEX idx_commande_date_statut ON commande(date_commande, statut_id);
CREATE INDEX idx_commande_statut_history ON commande_statut(commande_id, date_changement);
