PRAGMA foreign_keys = ON;

CREATE TABLE user_role (
    id INT PRIMARY KEY,
    label VARCHAR(255) NOT NULL -- Admin shopify / user
);

CREATE TABLE user (
    id INT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role_id INT,
    FOREIGN KEY (role_id) REFERENCES user_role(id)
);

CREATE TABLE session (
    id INT PRIMARY KEY,
    user_id INT,
    expired_at TEXT,
    created_at TEXT DEFAULT (datetime('now', 'localtime')),
    last_active_at TEXT,
    FOREIGN KEY (user_id) REFERENCES user(id)
);

CREATE TABLE categorie (
    id INT PRIMARY KEY,
    label VARCHAR(255)
);

CREATE TABLE produit (
    id INT PRIMARY KEY,
    label VARCHAR(255) NOT NULL,
    prix REAL NOT NULL
);

CREATE TABLE categorie_produit (
    id INT PRIMARY KEY,
    categorie_id INT NOT NULL,
    produit_id INT NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id),
    FOREIGN KEY (produit_id) REFERENCES produit(id)
);

CREATE TABLE vente (
    id INT PRIMARY KEY,
    user_id INT NOT NULL,
    date_vente TEXT DEFAULT (date('now')),
    FOREIGN KEY (user_id) REFERENCES user(id)
);

CREATE INDEX idx_user_vente ON vente (user_id);

CREATE TABLE vente_details (
    id INT PRIMARY KEY,
    vente_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    prix REAL NOT NULL,
    FOREIGN KEY (vente_id) REFERENCES vente(id),
    FOREIGN KEY (produit_id) REFERENCES produit(id)
);

CREATE TABLE historique_prix_produit (
    id INT PRIMARY KEY,
    produit_id INT NOT NULL,
    date_changement TEXT DEFAULT(date('now')),
    prix_ancien REAL NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produit(id)
);  

CREATE INDEX idx_historique ON historique_prix_produit (produit_id);

CREATE TRIGGER trg_historique_produit 
AFTER UPDATE OF prix ON produit
WHEN OLD.prix != NEW.prix
BEGIN 
    INSERT INTO historique_prix_produit (produit_id, prix_ancien)
    VALUES (OLD.id, OLD.prix);
END;