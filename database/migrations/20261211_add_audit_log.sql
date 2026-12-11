BEGIN;

-- ALTER TABLE audit_action ADD COLUMN code TEXT;
-- ALTER TABLE audit_action ADD COLUMN description TEXT;

UPDATE audit_action
SET code = 'legacy_action_' || id
WHERE code IS NULL;

UPDATE audit_action
SET label = COALESCE(label, code);

CREATE UNIQUE INDEX idx_audit_action_code ON audit_action(code);

-- ALTER TABLE audit_log ADD COLUMN action_id INTEGER REFERENCES audit_action(id);

INSERT OR IGNORE INTO audit_action (code, label, description) VALUES
    ('login_failed', 'Échec de connexion', 'Tentative de connexion refusée. Aucun mot de passe n’est enregistré.'),
    ('client_soft_deleted', 'Suppression logique d’un client', 'Client placé dans la corbeille.'),
    ('client_force_deleted', 'Suppression définitive d’un client', 'Client supprimé définitivement depuis la corbeille.'),
    ('client_trash_emptied', 'Vidage de la corbeille clients', 'Suppression définitive de clients depuis la corbeille.'),
    ('client_restored', 'Restauration d’un client', 'Client restauré depuis la corbeille.'),
    ('user_role_changed', 'Changement de rôle', 'Rôle d’un compte modifié par un administrateur.'),
    ('account_status_changed', 'Changement de statut d’un compte', 'Compte activé ou désactivé par un administrateur.');

INSERT OR IGNORE INTO audit_action (code, label)
SELECT lower(replace(trim(action_name), ' ', '_')), trim(action_name)
FROM audit_log
WHERE action_name IS NOT NULL AND trim(action_name) <> '';

INSERT OR IGNORE INTO audit_action (code, label)
VALUES ('legacy_unknown', 'Action existante non identifiée');

UPDATE audit_log
SET action_id = (
    SELECT id
    FROM audit_action
    WHERE code = lower(replace(trim(audit_log.action_name), ' ', '_'))
)
WHERE action_id IS NULL
  AND action_name IS NOT NULL;

UPDATE audit_log
SET action_id = (SELECT id FROM audit_action WHERE code = 'legacy_unknown')
WHERE action_id IS NULL;

CREATE INDEX idx_audit_log_created_at ON audit_log(created_at DESC);
CREATE INDEX idx_audit_log_action ON audit_log(action_id, created_at DESC);
CREATE INDEX idx_audit_log_user ON audit_log(user_id, created_at DESC);

COMMIT;
