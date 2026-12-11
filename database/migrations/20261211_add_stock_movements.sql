BEGIN;

CREATE TABLE mouvement_stock (
    id INTEGER PRIMARY KEY,
    produit_id INTEGER NOT NULL,
    user_id INTEGER,
    type TEXT NOT NULL CHECK (type IN ('entree', 'sortie')),
    quantite INTEGER NOT NULL CHECK (quantite > 0),
    motif TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produit_id) REFERENCES produit(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES user(id)
);

INSERT INTO mouvement_stock (produit_id, user_id, type, quantite, motif)
SELECT id, NULL, 'entree', stock, 'Reprise du stock existant'
FROM produit
WHERE stock > 0;

CREATE INDEX idx_mouvement_stock_produit_date
    ON mouvement_stock(produit_id, created_at DESC, id DESC);

ALTER TABLE produit DROP COLUMN stock;

COMMIT;
