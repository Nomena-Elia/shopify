CREATE TABLE commande_statut_sans_utilisateur (
    id INTEGER PRIMARY KEY,
    commande_id INTEGER NOT NULL,
    ancien_statut_id INTEGER,
    statut_id INTEGER NOT NULL,
    date_changement TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
    FOREIGN KEY (commande_id) REFERENCES commande(id) ON DELETE CASCADE,
    FOREIGN KEY (ancien_statut_id) REFERENCES statut(id),
    FOREIGN KEY (statut_id) REFERENCES statut(id)
);

INSERT INTO commande_statut_sans_utilisateur (id, commande_id, ancien_statut_id, statut_id, date_changement)
SELECT id, commande_id, ancien_statut_id, statut_id, date_changement
FROM commande_statut;

DROP TABLE commande_statut;
ALTER TABLE commande_statut_sans_utilisateur RENAME TO commande_statut;

CREATE INDEX idx_commande_statut_history ON commande_statut(commande_id, date_changement);
