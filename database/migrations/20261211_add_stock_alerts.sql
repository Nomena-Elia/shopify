ALTER TABLE produit ADD COLUMN stock INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0);
CREATE TABLE IF NOT EXISTS parametre (
    cle TEXT PRIMARY KEY,
    valeur TEXT NOT NULL
);
INSERT OR IGNORE INTO parametre (cle, valeur) VALUES ('seuil_stock_bas', '5');
