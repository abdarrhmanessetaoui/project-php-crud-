-- Insertion d'utilisateurs
-- Mot de passe pour admin: Admin123 (hashé)
-- Mot de passe pour client: Client123 (hashé)
TRUNCATE TABLE utilisateur;

INSERT INTO utilisateur (nom, email, mot_de_passe, role) VALUES
('Admin', 'admin@example.com', '123456', 'admin'),
('Client', 'client@example.com', '123456', 'client');


-- Insertion de catégories
INSERT INTO categorie (nom) VALUES
('Électronique'),
('Vêtements'),
('Alimentation');

-- Insertion de produits
INSERT INTO produit (nom, description, prix, image, id_categorie) VALUES
('Smartphone', 'Smartphone haut de gamme avec écran OLED', 799.99, 'phone.jpg', 1),
('Ordinateur portable', 'PC portable 16GB RAM, SSD 512GB', 1299.99, 'laptop.jpg', 1),
('T-shirt', 'T-shirt en coton 100%', 19.99, 'tshirt.jpg', 2),
('Pommes', 'Pommes bio, 1kg', 3.99, 'apples.jpg', 3),
('Casque audio', 'Casque sans fil avec réduction de bruit', 249.99, 'headphones.jpg', 1);