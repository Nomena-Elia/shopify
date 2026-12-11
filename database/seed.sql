-- 1. Rôles (id explicites pour correspondre à role_id)
INSERT INTO user_role (id, label) VALUES
    (1, 'Employe'),
    (2, 'Gestionnaire'),
    (3, 'Admin');

INSERT INTO audit_action (code, label, description) VALUES
    ('login_failed', 'Échec de connexion', 'Tentative de connexion refusée. Aucun mot de passe n’est enregistré.'),
    ('client_soft_deleted', 'Suppression logique d’un client', 'Client placé dans la corbeille.'),
    ('client_force_deleted', 'Suppression définitive d’un client', 'Client supprimé définitivement depuis la corbeille.'),
    ('client_trash_emptied', 'Vidage de la corbeille clients', 'Suppression définitive de clients depuis la corbeille.'),
    ('client_restored', 'Restauration d’un client', 'Client restauré depuis la corbeille.'),
    ('user_role_changed', 'Changement de rôle', 'Rôle d’un compte modifié par un administrateur.'),
    ('account_status_changed', 'Changement de statut d’un compte', 'Compte activé ou désactivé par un administrateur.');

-- 2. Comptes de démonstration actifs (mots de passe réservés au développement local)
INSERT INTO user (id, nom, prenom, email, password_hash, role_id, validated_at, email_verified_at, actif) VALUES
    (1, 'Rakoto', 'Nantenaina', 'employe@shopit.local', '$2y$12$pWB1iWUwH3hOMrAbYB7PeujQR3Kc0vo2Q3M9j/hnES2YDyotvC42y', 1, '2026-12-01 08:00:00', '2026-12-01 08:00:00', 1),
    (2, 'Andria', 'Miora', 'gestionnaire@shopit.local', '$2y$12$O35zWUArUUj2Cy4eRrwx5uT98Jb0GLUTjF9zT1YxWn4iuDauXPFBy', 2, '2026-12-01 08:15:00', '2026-12-01 08:15:00', 1),
    (3, 'Rabe', 'Hery', 'admin@shopit.local', '$2y$12$EyAO4uBQVMkG1mjo6XuJbOVrYBLuK1dVGEmhukAZ69dQsdmyOCWVi', 3, '2026-12-01 08:30:00', '2026-12-01 08:30:00', 1);

-- 2.1 Statuts de commande
INSERT OR IGNORE INTO statut (id, code, label) VALUES
    (1, 'draft', 'En attente'),
    (2, 'validated', 'Validée'),
    (3, 'delivered', 'Livrée'),
    (4, 'cancelled', 'Annulée');

-- Seuil global d'alerte pour les stocks faibles
INSERT INTO parametre (cle, valeur) VALUES ('seuil_stock_bas', '5');

-- 3. Clients
INSERT INTO client (id, nom, prenom, email) VALUES
    (1, 'Rasoa', 'Fanja', 'fanja.rasoa@example.mg'),
    (2, 'Randria', 'Tiana', 'tiana.randria@example.mg'),
    (3, 'Razafy', 'Koloina', 'koloina.razafy@example.mg'),
    (4, 'Rajaonarison', 'Lova', 'lova.rajaonarison@example.mg');

-- 4. Catégories de produits
INSERT INTO categorie (id, label) VALUES
    (1, 'Électronique'),
    (2, 'Accessoires'),
    (3, 'Maison & Bureau'),
    (4, 'Audio');

-- 5. Produits
INSERT INTO produit (id, label, prix, stock) VALUES
    (1, 'Clavier mécanique sans fil', 89.90, 12),
    (2, 'Souris ergonomique USB-C', 49.50, 4),
    (3, 'Casque audio circum-aural', 129.00, 3),
    (4, 'Lampe de bureau LED', 34.90, 15),
    (5, 'Hub USB-C 7 ports', 59.00, 9),
    (6, 'Support ordinateur portable', 42.00, 2);

INSERT INTO mouvement_stock (produit_id, user_id, type, quantite, motif) VALUES
    (1, 3, 'entree', 12, 'Stock initial de démonstration'),
    (2, 3, 'entree', 4, 'Stock initial de démonstration'),
    (3, 3, 'entree', 3, 'Stock initial de démonstration'),
    (4, 3, 'entree', 15, 'Stock initial de démonstration'),
    (5, 3, 'entree', 9, 'Stock initial de démonstration'),
    (6, 3, 'entree', 2, 'Stock initial de démonstration');

-- 6. Association catégories <-> produits
INSERT INTO categorie_produit (id, categorie_id, produit_id) VALUES
    (1, 1, 1),
    (2, 2, 1),
    (3, 1, 2),
    (4, 2, 2),
    (5, 1, 3),
    (6, 4, 3),
    (7, 3, 4),
    (8, 2, 5),
    (9, 3, 6);

-- 7. Commandes
INSERT INTO commande (id, client_id, user_id, date_commande, statut_id) VALUES
    (1, 1, 1, '2026-12-03', 2),
    (2, 2, 2, '2026-12-05', 1),
    (3, 1, 3, '2026-12-06', 3),
    (4, 3, 1, '2026-12-07', 4);

INSERT INTO commande_statut (commande_id, statut_id, user_id)
SELECT id, statut_id, user_id FROM commande;

-- 8. Détails des commandes
INSERT INTO commande_details (id, commande_id, produit_id, quantite, prix) VALUES
    (1, 1, 1, 1, 89.90),
    (2, 1, 2, 1, 49.50),
    (3, 2, 3, 2, 129.00),
    (4, 2, 4, 1, 34.90),
    (5, 3, 5, 1, 59.00),
    (6, 4, 6, 2, 42.00),
    (7, 4, 2, 1, 49.50);

-- 9. Commandes de démonstration supplémentaires réparties sur les 90 derniers jours
WITH RECURSIVE sequence(n) AS (
    SELECT 1
    UNION ALL
    SELECT n + 1 FROM sequence WHERE n < 100
)
INSERT INTO commande (id, client_id, user_id, date_commande, statut_id)
SELECT
    n + 4,
    ((n - 1) % 4) + 1,
    ((n - 1) % 3) + 1,
    date('now', printf('-%d days', (n - 1) % 90)),
    ((n - 1) % 4) + 1
FROM sequence;

INSERT INTO commande_statut (commande_id, statut_id, user_id, date_changement)
SELECT id, statut_id, user_id, datetime(date_commande)
FROM commande
WHERE id BETWEEN 5 AND 104;

WITH line_numbers(line_no) AS (
    VALUES (0), (1)
)
INSERT INTO commande_details (commande_id, produit_id, quantite, prix)
SELECT
    c.id,
    ((c.id + line_no - 5) % 6) + 1,
    ((c.id + line_no - 4) % 3) + 1,
    p.prix
FROM commande c
CROSS JOIN line_numbers
JOIN produit p ON p.id = ((c.id + line_no - 5) % 6) + 1
WHERE c.id BETWEEN 5 AND 104;

INSERT INTO menu (id, label, href, rang, niveau, parent_id) VALUES
    (1, 'Commandes', NULL, 1, 1, NULL),
    (2, 'Clients', NULL, 2, 1, NULL),
    (3, 'Produits', NULL, 3, 1, NULL),
    (4, 'Tableau de bord', '/admin/dashboard', 4, 1, NULL);

-- 2. Sous-menus (niveau = 2, parent_id = id du parent)
INSERT INTO menu (id, label, href, rang, niveau, parent_id) VALUES
    (5, 'Liste', '/commandes', 1, 2, 1),
    (6, 'Nouvelle', '/commandes/nouvelle', 2, 2, 1),
    (7, 'Liste', '/clients', 1, 2, 2),
    (8, 'Nouveau Client', '/clients/nouveau', 2, 2, 2),
    (9, 'Liste', '/produits', 1, 2, 3),
    (10, 'Nouveau Produit', '/produits/nouveau', 2, 2, 3);

UPDATE menu SET href = '/clients' WHERE id = 7;
UPDATE menu SET href = '/clients/nouveau' WHERE id = 8;

-- 3. Associations menu_role incluant explicitement les parents (niveau = 1)
-- Rôles : 1 = Employe | 2 = Gestionnaire | 3 = Admin
INSERT INTO menu_role (menu_id, role_id) VALUES
    -- Commandes (parent 1 + enfants 5, 6) -> Employe (1), Gestionnaire (2), Admin (3)
    (1, 1), (5, 1), (6, 1),
    (1, 2), (5, 2), (6, 2),
    (1, 3), (5, 3), (6, 3),

    -- Clients (parent 2 + enfants 7, 8) -> Gestionnaire (2), Admin (3)
    (2, 2), (7, 2), (8, 2),
    (2, 3), (7, 3), (8, 3),

    -- Produits : lecture pour tous les rôles, écriture réservée au Gestionnaire
    (3, 1), (9, 1),
    (3, 2), (9, 2), (10, 2),
    (3, 3), (9, 3),

    -- Tableau de bord -> Admin (3) uniquement
    (4, 3);

INSERT INTO menu (id, label, href, rang, niveau, parent_id) VALUES
    (13, 'Compte', '/admin/comptes', 5, 1, null);
INSERT INTO menu_role (menu_id, role_id) 
    VALUES (13, 3);

    INSERT INTO menu (id, label, href, rang, niveau, parent_id) VALUES
    (14, 'Journal', '/admin/journal', 5, 1, null);
INSERT INTO menu_role (menu_id, role_id) 
    VALUES (14, 3);
