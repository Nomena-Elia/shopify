INSERT INTO user_role (id, label) VALUES
	(1, 'admin'),
	(2, 'client');

INSERT INTO user (id, nom, prenom, email, password_hash, role_id)
VALUES (1, 'RABE', 'Koto', 'rabe.koto@gmail.com', '$2y$12$e1F2xCXZ5xcUo2hCb7j08.s6zezjrtzrKHMB4k3G0ri0xjt9RKhqC', 2);

INSERT INTO categorie (id, label) VALUES
	(1, 'Ordinateurs'),
	(2, 'Peripheriques'),
	(3, 'Accessoires');

INSERT INTO produit (id, label, prix) VALUES
	(1, 'Ordinateur portable', 899.99),
	(2, 'Ecran 24 pouces', 179.50),
	(3, 'Clavier sans fil', 49.90),
	(4, 'Souris sans fil', 29.90),
	(5, 'Sacoche ordinateur', 39.90);

INSERT INTO categorie_produit (id, categorie_id, produit_id) VALUES
	(1, 1, 1),
	(2, 2, 2),
	(3, 2, 3),
	(4, 2, 4),
	(5, 3, 5);

INSERT INTO vente (id, user_id, date_vente) VALUES
	(1, 1, '2026-12-01'),
	(2, 1, '2026-12-05');

INSERT INTO vente_details (id, vente_id, produit_id, quantite, prix) VALUES
	(1, 1, 1, 1, 899.99),
	(2, 1, 4, 1, 29.90),
	(3, 2, 3, 2, 49.90),
	(4, 2, 5, 1, 39.90);