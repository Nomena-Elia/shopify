ALTER TABLE produit ADD COLUMN deleted_at TEXT DEFAULT NULL;
ALTER TABLE produit ADD COLUMN deleted_by INTEGER DEFAULT NULL REFERENCES user(id);
CREATE INDEX IF NOT EXISTS idx_produit_deleted_at ON produit(deleted_at);
