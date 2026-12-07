-- 1. Rôles (id explicites pour correspondre à role_id)
INSERT INTO user_role (id, label) VALUES
    (1, 'Employe'),
    (2, 'Gestionnaire'),
    (3, 'Admin');

-- 2. 3 comptes utilisateurs actifs (mot de passe de test : "Admin123!", "Gestion123!", "Employe123!")
-- Hash générés avec password_hash(..., PASSWORD_DEFAULT)
INSERT INTO user (id, nom, prenom, email, password_hash, role_id, validated_at, actif) VALUES
    (1, 'Rakoto', 'Nantenaina', 'employe@shopit.local', '$2y$12$CuNtg9NqYSq3y9eyBXAMb.a0KjVm9gLGbXxM.c9T9agAzh6aBZkqm', 1, '2026-12-01 08:00:00', 1),
    (2, 'Andria', 'Miora', 'gestionnaire@shopit.local', '$2y$12$CuNtg9NqYSq3y9eyBXAMb.a0KjVm9gLGbXxM.c9T9agAzh6aBZkqm', 2, '2026-12-01 08:15:00', 1),
    (3, 'Rabe', 'Hery', 'admin@shopit.local', '$2y$12$CuNtg9NqYSq3y9eyBXAMb.a0KjVm9gLGbXxM.c9T9agAzh6aBZkqm', 3, '2026-12-01 08:30:00', 1);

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
INSERT INTO produit (id, label, prix) VALUES
    (1, 'Clavier mécanique sans fil', 89.90),
    (2, 'Souris ergonomique USB-C', 49.50),
    (3, 'Casque audio circum-aural', 129.00),
    (4, 'Lampe de bureau LED', 34.90),
    (5, 'Hub USB-C 7 ports', 59.00),
    (6, 'Support ordinateur portable', 42.00);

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
INSERT INTO commande (id, client_id, date_commande) VALUES
    (1, 1, '2026-12-03'),
    (2, 2, '2026-12-05'),
    (3, 1, '2026-12-06'),
    (4, 3, '2026-12-07');

-- 8. Détails des commandes
INSERT INTO commande_details (id, commande_id, produit_id, quantite, prix) VALUES
    (1, 1, 1, 1, 89.90),
    (2, 1, 2, 1, 49.50),
    (3, 2, 3, 2, 129.00),
    (4, 2, 4, 1, 34.90),
    (5, 3, 5, 1, 59.00),
    (6, 4, 6, 2, 42.00),
    (7, 4, 2, 1, 49.50);