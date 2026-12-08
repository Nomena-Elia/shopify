ALTER TABLE commande
ADD COLUMN statut TEXT NOT NULL DEFAULT 'draft'
CHECK (statut IN ('draft', 'validated', 'delivered', 'cancelled'));
