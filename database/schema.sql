PRAGMA foreign_keys = ON;

CREATE TABLE user_role (
    id INTEGER PRIMARY KEY,
    label VARCHAR(255) NOT NULL, -- Admin / Gestionnaire / Employe
    home_page VARCHAR(255)
);

CREATE TABLE user (
    id INTEGER PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role_id INTEGER DEFAULT 1, -- Employe
    validated_at TEXT DEFAULT NULL,
    email_verified_at TEXT DEFAULT NULL,
    pending_email TEXT DEFAULT NULL,
    actif INTEGER DEFAULT 0,
    avatar_path TEXT DEFAULT NULL,
    FOREIGN KEY (role_id) REFERENCES user_role(id)
);

CREATE TABLE form_submission (
    token TEXT PRIMARY KEY,
    user_id INTEGER,
    result_path TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE SET NULL
);

CREATE TABLE client (
    id INTEGER PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    deleted_at TEXT DEFAULT NULL,
    deleted_by INTEGER,
    FOREIGN KEY (deleted_by) REFERENCES user(id)
);

CREATE TABLE session (
    id INTEGER PRIMARY KEY,
    user_id INTEGER,
    duration INTEGER NOT NULL DEFAULT 86400,
    created_at TEXT DEFAULT (datetime('now', 'localtime')),
    last_active_at TEXT,
    FOREIGN KEY (user_id) REFERENCES user(id)
);

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY,
    label VARCHAR(255)
);

CREATE TABLE produit (
    id INTEGER PRIMARY KEY,
    label VARCHAR(255) NOT NULL,
    prix REAL NOT NULL,
    image_path TEXT NOT NULL DEFAULT 'product-placeholder.jpg',
    deleted_at TEXT DEFAULT NULL,
    deleted_by INTEGER DEFAULT NULL,
    FOREIGN KEY (deleted_by) REFERENCES user(id)
);

CREATE INDEX idx_produit_deleted_at ON produit(deleted_at);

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

CREATE INDEX idx_mouvement_stock_produit_date
    ON mouvement_stock(produit_id, created_at DESC, id DESC);

CREATE TABLE parametre (
    cle TEXT PRIMARY KEY,
    valeur TEXT NOT NULL
);

CREATE TABLE statut (
    id INTEGER PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    label VARCHAR(100) NOT NULL
);

CREATE TABLE categorie_produit (
    id INTEGER PRIMARY KEY,
    categorie_id INTEGER NOT NULL,
    produit_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id),
    FOREIGN KEY (produit_id) REFERENCES produit(id)
);

CREATE TABLE commande (
    id INTEGER PRIMARY KEY,
    client_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    date_commande TEXT DEFAULT (date('now')),
    statut_id INTEGER NOT NULL DEFAULT 1,
    FOREIGN KEY (client_id) REFERENCES client(id),
    FOREIGN KEY (statut_id) REFERENCES statut(id)
);

CREATE TABLE commande_statut (
    id INTEGER PRIMARY KEY,
    commande_id INTEGER NOT NULL,
    ancien_statut_id INTEGER,
    statut_id INTEGER NOT NULL,
    user_id INTEGER,
    date_changement TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
    FOREIGN KEY (commande_id) REFERENCES commande(id) ON DELETE CASCADE,
    FOREIGN KEY (ancien_statut_id) REFERENCES statut(id),
    FOREIGN KEY (statut_id) REFERENCES statut(id),
    FOREIGN KEY (user_id) REFERENCES user(id)
);

CREATE INDEX idx_commande_date_statut ON commande(date_commande, statut_id);
CREATE INDEX idx_commande_statut_history ON commande_statut(commande_id, date_changement);

CREATE INDEX idx_user_commande ON commande (client_id);
CREATE INDEX idx_commande_user ON commande (user_id);

CREATE TABLE commande_details (
    id INTEGER PRIMARY KEY,
    commande_id INTEGER NOT NULL,
    produit_id INTEGER NOT NULL,
    quantite INTEGER NOT NULL,
    prix REAL NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commande(id),
    FOREIGN KEY (produit_id) REFERENCES produit(id)
);

CREATE TABLE historique_prix_produit (
    id INTEGER PRIMARY KEY,
    produit_id INTEGER NOT NULL,
    date_changement TEXT DEFAULT(date('now')),
    prix_ancien REAL NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produit(id)
);  

CREATE INDEX idx_historique ON historique_prix_produit (produit_id);
CREATE TABLE menu (
    id INTEGER PRIMARY KEY,
    label VARCHAR(255) NOT NULL,
    href VARCHAR(255),
    rang INTEGER NOT NULL, 
    niveau INTEGER NOT NULL,
    parent_id INTEGER,
    FOREIGN KEY (parent_id) REFERENCES menu(id)
);

CREATE TABLE menu_role (
    id INTEGER PRIMARY KEY,
    menu_id INTEGER NOT NULL,
    role_id INTEGER NOT NULL,
    FOREIGN KEY (menu_id) REFERENCES menu(id),
    FOREIGN KEY (role_id) REFERENCES user_role(id)
);

CREATE INDEX idx_menu_role ON menu_role(role_id);

CREATE TRIGGER trg_historique_produit 
AFTER UPDATE OF prix ON produit
WHEN OLD.prix != NEW.prix
BEGIN 
    INSERT INTO historique_prix_produit (produit_id, prix_ancien)
    VALUES (OLD.id, OLD.prix);
END;

CREATE VIEW v_client_actif AS 
SELECT * FROM client
WHERE deleted_at IS NULL;

CREATE VIEW v_most_sold_products AS
SELECT p.*, SUM(cd.quantite) AS qte, c.date_commande FROM produit p
JOIN commande_details cd ON p.id = cd.produit_id
JOIN commande c ON c.id = cd.commande_id
GROUP BY p.id  
ORDER BY qte DESC;

-- Niveau 3

CREATE TABLE jeton (
    id INTEGER PRIMARY KEY,
    token_hash VARCHAR(255) NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    user_id INT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    used_at TEXT
);

CREATE INDEX idx_jeton_user_active ON jeton(user_id, expires_at, used_at);

CREATE TABLE email_verification_token (
    id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL,
    target_email VARCHAR(255) NOT NULL,
    token_hash VARCHAR(64) NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    used_at TEXT,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
);

CREATE UNIQUE INDEX idx_user_pending_email
    ON user(pending_email)
    WHERE pending_email IS NOT NULL;

CREATE INDEX idx_email_verification_token_user
    ON email_verification_token(user_id, expires_at, used_at);

CREATE TABLE audit_action (
    id INTEGER PRIMARY KEY,
    code VARCHAR(100) NOT NULL UNIQUE,
    label VARCHAR(255) NOT NULL,
    description TEXT
);

CREATE TABLE audit_log (
    id INTEGER PRIMARY KEY,
    action_id INTEGER NOT NULL,
    action_description TEXT NOT NULL,
    user_id INTEGER,
    user_email VARCHAR(255),
    user_role VARCHAR(255),
    success INTEGER NOT NULL CHECK (success IN (0, 1)),
    object_type VARCHAR(100),
    object_id VARCHAR(100),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (action_id) REFERENCES audit_action(id)
);

CREATE INDEX idx_audit_log_created_at ON audit_log(created_at DESC);
CREATE INDEX idx_audit_log_action ON audit_log(action_id, created_at DESC);
CREATE INDEX idx_audit_log_user ON audit_log(user_id, created_at DESC);
