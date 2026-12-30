CREATE DATABASE IF NOT EXISTS elegance_casa;
USE elegance_casa;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'client',
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categorie_id INT NOT NULL,
    marque VARCHAR(255) NOT NULL DEFAULT '',
    nom VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 100,
    image VARCHAR(255) DEFAULT '',
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    statut VARCHAR(50) NOT NULL DEFAULT 'En attente',
    adresse_livraison TEXT DEFAULT NULL,
    date_commande DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantite INT NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT INTO categories (nom) VALUES
('Parfums Homme'),
('Parfums Arabe'),
('Coffrets Cadeaux'),
('Eaux de Toilette'),
('Parfums d''Intérieur'),
('Soins du Corps');

-- ============================================
-- PARFUMS HOMME (cat_id = 1) - Designers
-- ============================================

INSERT INTO products (categorie_id, marque, nom, description, prix, stock, image) VALUES
(1, 'Giorgio Armani', 'Acqua Di Giò Eau de Parfum', 'L''eau de parfum iconique aux notes d''eau de mer, de bergamote de Calabre et de bois de cèdre. Une fragrance aquatique et sensuelle.', 1200.00, 15, 'acqua-di-gio-edp.png'),
(1, 'Giorgio Armani', 'Acqua Di Giò Parfum', 'La version parfum, plus intense et plus profonde. Notes de mer, de lavande et de bois de santal pour un caractère affirmé.', 1400.00, 12, 'acqua-di-gio-parfum.png'),
(1, 'Giorgio Armani', 'Armani Code', 'Un oriental épicé aux notes de bergamote, de fleur d''olivier et de bois de gaïac. Mystérieux et élégant.', 1100.00, 18, 'armani-code.png'),
(1, 'Giorgio Armani', 'Stronger With You Absolutely', 'Une fragrance gourmande et épicée aux notes de vanille, de marron glacé et de lavande. Puissante et addictive.', 1050.00, 14, 'stronger-with-you-absolutely.png'),
(1, 'Giorgio Armani', 'Stronger With You Intensely', 'Une version plus intense aux notes de poivre rose, de cannelle et de cuir. Captivante et envoûtante.', 1050.00, 14, 'stronger-with-you-intensely.png'),
(1, 'Guerlain', 'L''Homme Idéal L''Intense', 'Un parfum oriental épicé aux notes d''amande, de cuir et de vanille. L''homme idéal dans sa version la plus intense.', 1300.00, 10, 'homme-ideal-lintense.png'),
(1, 'Guerlain', 'Guerlain Homme Eau de Parfum', 'Boisé et épicé aux notes de rhum, de tabac et de bois précieux. Sophistiqué et viril.', 1100.00, 12, 'guerlain-homme-edp.png'),
(1, 'Guerlain', 'Aqua Allegoria', 'Fraîche et vibrante, cette fragrance aux notes d''agrumes, de fleurs et de bois légers évoque un jardin italien ensoleillé.', 900.00, 16, 'aqua-allegoria.png'),
(1, 'Yves Saint Laurent', 'L''Homme', 'Un parfum floral et boisé aux notes de bergamote, de fleur de gingembre et de bois de cèdre. Élégance et modernité.', 950.00, 15, 'ysl-lhomme.png'),
(1, 'Yves Saint Laurent', 'L''Homme Le Parfum', 'La version parfum, plus intense et plus profonde. Notes de bois de santal, de vanille et de cuir. Charisme irrésistible.', 1200.00, 12, 'ysl-lhomme-parfum.png'),
(1, 'Yves Saint Laurent', 'La Nuit de L''Homme Le Parfum', 'Un parfum nocturne aux notes de cardamome, de lavande et de bois de cèdre. Mystérieux et séduisant.', 1300.00, 10, 'la-nuit-de-lhomme-parfum.png'),
(1, 'Yves Saint Laurent', 'Y Eau de Parfum', 'Un parfum fougère et épicé aux notes de pomme verte, de sauge et de cèdre. Énergie et détermination.', 1100.00, 14, 'ysl-y-edp.png'),
(1, 'Givenchy', 'Gentleman', 'Un parfum floral et épicé aux notes de poivre, d''iris et de bois de cèdre. L''élégance à la française.', 950.00, 16, 'givenchy-gentleman.png'),
(1, 'Givenchy', 'Gentleman Boisée', 'Une version boisée aux notes de poivre noir, de bois d''acajou et de vanille. Chaleureuse et enveloppante.', 1100.00, 14, 'givenchy-gentleman-boisee.png'),
(1, 'Givenchy', 'Gentleman Réserve Privée', 'Une fragrance gourmande aux notes de poire, de cacahuète grillée et de bois précieux. Raffinement absolu.', 1300.00, 10, 'givenchy-gentleman-reserve-privee.png'),
(1, 'Versace', 'Eros Energy Eau de Parfum', 'Une explosion d''énergie aux notes de citron, de fruits rouges et de bois de cèdre. Dynamique et captivante.', 900.00, 18, 'versace-eros-energy.png'),
(1, 'Versace', 'Dylan Blue Pour Homme', 'Un parfum aquatique et boisé aux notes de violette, de bois de patchouli et de musc. Moderne et élégant.', 850.00, 20, 'versace-dylan-blue.png'),
(1, 'Rabanne', '1 Million Parfum', 'Un parfum épicé et cuir aux notes de sangria, de cuir et d''ambre. Puissant et audacieux.', 1000.00, 16, '1-million-parfum.png'),
(1, 'Rabanne', 'Invictus', 'Un parfum aromatique aux notes de mer, de grapefruit et de bois de guaiac. Frais et victorieux.', 850.00, 20, 'invictus.png'),
(1, 'Rabanne', 'Invictus Victory Elixir', 'La version elixir, plus intense et plus profonde. Notes de vanille, de bois précieux et de musc. Irrésistible.', 1100.00, 12, 'invictus-victory-elixir.png'),
(1, 'Rabanne', 'Scandal Pour Homme', 'Un parfum gourmand aux notes de miel, de sauge et de bois de santal. Élégant et provocant.', 1000.00, 15, 'scandal-pour-homme.png'),
(1, 'Dior', 'Dior Homme Intense', 'Un parfum iris-cuir aux notes d''iris, de cuir et de bois de cèdre. Sophistiqué et masculin.', 1300.00, 12, 'dior-homme-intense.png'),
(1, 'Dior', 'Sauvage', 'Un parfum aromatique aux notes de bergamote, de poivre de Sichuan et d''ambre. Sauvage et libre.', 1200.00, 18, 'dior-sauvage.png'),
(1, 'Chanel', 'Bleu de Chanel', 'Un parfum boisé aromatique aux notes de citron, de menthe et de bois de santal. Le parfum de l''homme libre.', 1300.00, 16, 'bleu-de-chanel.png'),
(1, 'Chanel', 'Allure Homme Sport Cologne', 'Une eau de cologne fraîche et vibrante aux notes d''agrumes, de cèdre et de musc. Sportif et élégant.', 950.00, 18, 'allure-homme-sport-cologne.png'),
(1, 'Dolce & Gabbana', 'Light Blue Pour Homme', 'Un parfum méditerranéen aux notes de citron, de thym et de bois de cèdre. Fraîcheur italienne.', 1000.00, 15, 'light-blue-homme.png'),
(1, 'Dolce & Gabbana', 'Light Blue Summer Vibes Pour Homme', 'L''édition été, plus fraîche et plus pétillante. Notes de citron, de basilic et de bois léger.', 900.00, 16, 'light-blue-summer-vibes.png'),
(1, 'Tom Ford', 'Ombré Leather', 'Un parfum cuir-épicé aux notes de cuir, de jasmin et de bois de santal. Luxueux et envoûtant.', 2200.00, 8, 'tom-ford-ombre-leather.png'),
(1, 'Tom Ford', 'Noir Extrême', 'Un parfum oriental aux notes de vanille, de bois de santal et de résine de benjoin. Mystérieux et intense.', 2000.00, 8, 'tom-ford-noir-extreme.png'),
(1, 'Calvin Klein', 'CK One Shock for Him', 'Un parfum épicé et audacieux. Tête de lavande, clémentine et concombre. Cœur de cardamome, poivre noir et basilic. Fond de tabac, ambre et patchouli. Électrique et addictif.', 550.00, 25, 'ck-one-shock.png'),
(1, 'Valentino', 'Uomo Born in Roma', 'Un parfum boisé épicé aux notes de poivre, de bois de cèdre et de vanille. Bold et italien.', 1100.00, 14, 'valentino-born-in-roma.png'),
(1, 'Carolina Herrera', '212 Sexy Men', 'Un parfum oriental aux notes de gingembre, de fleur de violette et de bois de santal. Sensuel et élégant.', 900.00, 15, '212-sexy-men.png'),
(1, 'Creed', 'Aventus', 'Un parfum fruity-boisé aux notes d''ananas, de bouleau et de musc. Le roi des niche, puissant et unique.', 3500.00, 6, 'creed-aventus.png'),
(1, 'Gucci', 'Gucci Guilty Pour Homme', 'Un parfum aromatique aux notes de lavande, de citron et de bois de cèdre. Audacieux et sensuel.', 1000.00, 14, 'gucci-guilty-homme.png');

-- ============================================
-- PARFUMS ARABE (cat_id = 2) - Ibraheem Al.Qurashi
-- ============================================

INSERT INTO products (categorie_id, marque, nom, description, prix, stock, image) VALUES
(2, 'Ibraheem Al.Qurashi', 'White Secret Diamond', 'Un parfum oriental délicat aux notes de fleur de cerisier, de musc blanc et d''ambre. Pureté et élégance.', 1000.00, 10, 'white-secret-diamond.png'),
(2, 'Ibraheem Al.Qurashi', 'Pink Diamond Sakura', 'Floral et féminin aux notes de sakura, de pivoine et de bois précieux. Romantique et envoûtant.', 1000.00, 10, 'pink-diamond-sakura.png'),
(2, 'Ibraheem Al.Qurashi', 'Blue Diamond', 'Aquatique et frais aux notes de mer, de bergamote et de bois de cèdre. Élégance marine.', 900.00, 12, 'blue-diamond.png'),
(2, 'Ibraheem Al.Qurashi', 'Blue Diamond Aqua', 'Version aquatique plus intense aux notes d''eau de mer, de lavande et de musc. Fraîcheur absolue.', 900.00, 12, 'blue-diamond-aqua.png'),
(2, 'Ibraheem Al.Qurashi', 'Green Diamond', 'Boisé et frais aux notes de thé vert, de vétiver et de bois de santal. Nature et raffinement.', 900.00, 12, 'green-diamond.png'),
(2, 'Ibraheem Al.Qurashi', 'Grey Pearl Diamond', 'Élégant et sophistiqué aux notes de bois précieux, de musc et d''ambre gris. Distinction absolue.', 900.00, 12, 'grey-pearl-diamond.png'),
(2, 'Ibraheem Al.Qurashi', 'Black Diamond Intense', 'Oriental intense aux notes d''encens, de bois précieux et de musc noir. Puissance et mystère.', 1000.00, 10, 'black-diamond-intense.png'),
(2, 'Ibraheem Al.Qurashi', 'Black Carbon Diamond', 'Moderne et urbain aux notes de cuir, de bois carbonisé et de patchouli. Caractère affirmé.', 900.00, 12, 'black-carbon-diamond.png'),
(2, 'Ibraheem Al.Qurashi', 'Black Diamond Incense', 'Encensé et mystérieux aux notes d''encens, d''ambre et de bois précieux. Rituels sacrés.', 1000.00, 10, 'black-diamond-incense.png'),
(2, 'Ibraheem Al.Qurashi', 'Cullinan Diamond', 'Le diamant le plus pur. Notes de musc blanc, d''ambre et de bois précieux. Luxe absolu.', 1200.00, 8, 'cullinan-diamond.png'),
(2, 'Ibraheem Al.Qurashi', 'White Regent Diamond', 'Royal et majestueux aux notes d''ambrette, de bois de santal et de musc. Noblesse olfactive.', 1000.00, 10, 'white-regent-diamond.png'),
(2, 'Ibraheem Al.Qurashi', 'Nude Coral Diamond', 'Floral et tendre aux notes de rose, de corail et de bois léger. Délicatesse et fraîcheur.', 900.00, 12, 'nude-coral-diamond.png'),
(2, 'Ibraheem Al.Qurashi', 'Purple Heart Diamond', 'Royal et épicé aux notes de safran, de violette et de bois précieux. Courage et élégance.', 900.00, 12, 'purple-heart-diamond.png'),
(2, 'Ibraheem Al.Qurashi', 'Emerald Soul Diamond', 'Boisé et vert aux notes de vétiver, de feuille de tabac et de bois précieux. Âme naturelle.', 900.00, 12, 'emerald-soul-diamond.png'),
(2, 'Ibraheem Al.Qurashi', 'Oud Forest', 'Boisé profond aux notes d''oud, de bois précieux et de mousse. Forêt enchantée.', 800.00, 14, 'oud-forest.png'),
(2, 'Ibraheem Al.Qurashi', 'Black Musk', 'Oriental intense aux notes de musc noir, d''ambre et de bois précieux. Séduction absolue.', 800.00, 14, 'black-musk.png'),
(2, 'Ibraheem Al.Qurashi', 'Greek Tobacco', 'Tabac noble aux notes de tabac grec, de miel et de bois précieux. Méditerranéen et raffiné.', 700.00, 15, 'greek-tobacco.png'),
(2, 'Ibraheem Al.Qurashi', 'Brazilian Tobacco', 'Tabac fruité aux notes de tabac brésilien, de fruits tropicaux et de bois précieux. Exotique et ensoleillé.', 700.00, 15, 'brazilian-tobacco.png'),
(2, 'Ibraheem Al.Qurashi', 'Spanish Tobacco', 'Tabac épicé aux notes de tabac espagnol, de poivre et de cuir. Passionné et intense.', 700.00, 15, 'spanish-tobacco.png'),
(2, 'Ibraheem Al.Qurashi', 'French Tobacco', 'Tabac élégant aux notes de tabac français, de lavande et de bois précieux. Raffinement parisien.', 700.00, 15, 'french-tobacco.png'),
(2, 'Ibraheem Al.Qurashi', 'Emirates Tobacco', 'Tabac royal aux notes de tabac émirati, de safran et d''ambre. Luxe et majesté.', 750.00, 14, 'emirates-tobacco.png'),
(2, 'Ibraheem Al.Qurashi', 'Dominican Tobacco', 'Tabac doux aux notes de tabac dominicain, de vanille et de bois précieux. Douceur tropicale.', 700.00, 15, 'dominican-tobacco.png'),
(2, 'Ibraheem Al.Qurashi', 'Cuban Tobacco', 'Tabac audacieux aux notes de tabac cubain, de rhum et de cuir. Libre et passionné.', 700.00, 15, 'cuban-tobacco.png'),
(2, 'Ibraheem Al.Qurashi', 'Jamaican Tobacco', 'Tabac tropical aux notes de tabac jamaïcain, de fruits de la passion et de bois précieux. Exotique et vibrant.', 700.00, 15, 'jamaican-tobacco.png'),
(2, 'Ibraheem Al.Qurashi', 'Mexican Tobacco', 'Tabac épicé aux notes de tabac mexicain, de piment et de bois précieux. Audacieux et pétillant.', 700.00, 15, 'mexican-tobacco.png'),
(2, 'Ibraheem Al.Qurashi', 'Sunrise Melody', 'Aromatique et frais aux notes d''agrumes, de fleurs et de bois léger. Lever de soleil paradisiaque.', 650.00, 18, 'sunrise-melody.png'),
(2, 'Ibraheem Al.Qurashi', 'Ocean Whisper', 'Aquatique et iodé aux notes de mer, de varech et de bois précieux. Brise marine envoûtante.', 650.00, 18, 'ocean-whisper.png'),
(2, 'Ibraheem Al.Qurashi', 'Chasing Waves', 'Frais et pétillant aux notes de fruits de la mer, de bergamote et de musc. Énergie vaporeuse.', 650.00, 18, 'chasing-waves.png'),
(2, 'Ibraheem Al.Qurashi', 'Riviera Sunset', 'Chaleureux et fruité aux notes de fruits mûrs, d''ambre et de bois léger. Coucher de soleil méditerranéen.', 650.00, 18, 'riviera-sunset.png'),
(2, 'Ibraheem Al.Qurashi', 'Sea Breeze', 'Iodé et rafraîchissant aux notes de mer, de citron et de bois de cèdre. Brise océanique.', 650.00, 18, 'sea-breeze.png'),
(2, 'Ibraheem Al.Qurashi', 'Red Coral', 'Fruité et vibrant aux notes de fruits rouges, de fleurs et de bois précieux. Corail rouge ensoleillé.', 650.00, 18, 'red-coral.png');

INSERT INTO users (nom, prenom, email, password, role) VALUES
('Moslih', 'Soufiane', 'soufiane@gmail.com', MD5('soufiane2007'), 'admin');

INSERT INTO users (nom, prenom, email, password, role) VALUES
('Test', 'Client', 'client@test.com', MD5('client123'), 'client');
