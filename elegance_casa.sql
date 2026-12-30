-- Elegance Casa Database
-- Import via phpMyAdmin

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 ;

INSERT INTO `categories` (`id`, `nom`) VALUES ('1', 'Parfums Homme');
INSERT INTO `categories` (`id`, `nom`) VALUES ('2', 'Parfums Arabe');
INSERT INTO `categories` (`id`, `nom`) VALUES ('3', 'Coffrets Cadeaux');
INSERT INTO `categories` (`id`, `nom`) VALUES ('4', 'Eaux de Toilette');
INSERT INTO `categories` (`id`, `nom`) VALUES ('5', 'Parfums d\'Intérieur');
INSERT INTO `categories` (`id`, `nom`) VALUES ('6', 'Soins du Corps');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'client',
  `date_creation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 ;

INSERT INTO `users` (`id`, `nom`, `prenom`, `email`, `password`, `role`, `date_creation`) VALUES ('1', 'Moslih', 'Soufiane', 'soufiane@gmail.com', 'dff834687030b4ca7eb9019eb7ff422e', 'admin', '2026-07-20 19:01:09');
INSERT INTO `users` (`id`, `nom`, `prenom`, `email`, `password`, `role`, `date_creation`) VALUES ('2', 'Test', 'Client', 'client@test.com', '3677b23baa08f74c28aba07f0cb6554e', 'client', '2026-07-20 19:01:09');

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `categorie_id` int NOT NULL,
  `marque` varchar(255) NOT NULL DEFAULT '',
  `nom` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '100',
  `image` varchar(255) DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `categorie_id` (`categorie_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=147 DEFAULT CHARSET=utf8mb4 ;

INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('66', '1', 'Giorgio Armani', 'Acqua Di Giò Eau de Parfum', 'L\'eau de parfum iconique aux notes d\'eau de mer, de bergamote de Calabre et de bois de cèdre. Une fragrance aquatique et sensuelle.', '1200.00', '15', 'acqua-di-gio.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('67', '1', 'Giorgio Armani', 'Acqua Di Giò Parfum', 'La version parfum, plus intense et plus profonde. Notes de mer, de lavande et de bois de santal pour un caractère affirmé.', '1400.00', '12', 'Acqua-Di-Gio-Parfum.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('68', '1', 'Giorgio Armani', 'Armani Code', 'Un oriental épicé aux notes de bergamote, de fleur d\'olivier et de bois de gaïac. Mystérieux et élégant.', '1100.00', '18', 'armani-code.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('69', '1', 'Giorgio Armani', 'Stronger With You Absolutely', 'Une fragrance gourmande et épicée aux notes de vanille, de marron glacé et de lavande. Puissante et addictive.', '1050.00', '14', 'stronger-with-you-absolutely.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('70', '1', 'Giorgio Armani', 'Stronger With You Intensely', 'Une version plus intense aux notes de poivre rose, de cannelle et de cuir. Captivante et envoûtante.', '1050.00', '14', 'intensely.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('73', '1', 'Guerlain', 'Aqua Allegoria', 'Fraîche et vibrante, cette fragrance aux notes d\'agrumes, de fleurs et de bois légers évoque un jardin italien ensoleillé.', '900.00', '16', 'aqua-allegoria.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('74', '1', 'Yves Saint Laurent', 'L\'Homme', 'Un parfum floral et boisé aux notes de bergamote, de fleur de gingembre et de bois de cèdre. Élégance et modernité.', '950.00', '15', 'la-nuit-de-lhomme2.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('75', '1', 'Yves Saint Laurent', 'L\'Homme Le Parfum', 'La version parfum, plus intense et plus profonde. Notes de bois de santal, de vanille et de cuir. Charisme irrésistible.', '1200.00', '12', 'l-homme-y.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('76', '1', 'Yves Saint Laurent', 'La Nuit de L\'Homme Le Parfum', 'Un parfum nocturne aux notes de cardamome, de lavande et de bois de cèdre. Mystérieux et séduisant.', '1300.00', '10', 'la-nuit-de-lhomme.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('77', '1', 'Yves Saint Laurent', 'Y Eau de Parfum', 'Un parfum fougère et épicé aux notes de pomme verte, de sauge et de cèdre. Énergie et détermination.', '1100.00', '14', 'yves-saint-laurent-y-eau-de-parfum.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('78', '1', 'Givenchy', 'Gentleman', 'Un parfum floral et épicé aux notes de poivre, d\'iris et de bois de cèdre. L\'élégance à la française.', '950.00', '16', 'gentelman.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('79', '1', 'Givenchy', 'Gentleman Boisée', 'Une version boisée aux notes de poivre noir, de bois d\'acajou et de vanille. Chaleureuse et enveloppante.', '1100.00', '14', 'boisee.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('80', '1', 'Givenchy', 'Gentleman Réserve Privée', 'Une fragrance gourmande aux notes de poire, de cacahuète grillée et de bois précieux. Raffinement absolu.', '1300.00', '10', 'Gentleman-Reserve-Privee.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('81', '1', 'Versace', 'Eros Energy Eau de Parfum', 'Une explosion d\'énergie aux notes de citron, de fruits rouges et de bois de cèdre. Dynamique et captivante.', '900.00', '18', 'versace-eros-energy.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('82', '1', 'Versace', 'Dylan Blue Pour Homme', 'Un parfum aquatique et boisé aux notes de violette, de bois de patchouli et de musc. Moderne et élégant.', '850.00', '20', 'versace-dylan-blue.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('83', '1', 'Rabanne', '1 Million Parfum', 'Un parfum épicé et cuir aux notes de sangria, de cuir et d\'ambre. Puissant et audacieux.', '1000.00', '16', 'one-miilion.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('84', '1', 'Rabanne', 'Invictus', 'Un parfum aromatique aux notes de mer, de grapefruit et de bois de guaiac. Frais et victorieux.', '850.00', '20', 'invictus.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('85', '1', 'Rabanne', 'Invictus Victory Elixir', 'La version elixir, plus intense et plus profonde. Notes de vanille, de bois précieux et de musc. Irrésistible.', '1100.00', '12', 'invictus-elexir.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('86', '1', 'Rabanne', 'Scandal Pour Homme', 'Un parfum gourmand aux notes de miel, de sauge et de bois de santal. Élégant et provocant.', '1000.00', '15', 'scandale.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('87', '1', 'Dior', 'Dior Homme Intense', 'Un parfum iris-cuir aux notes d\'iris, de cuir et de bois de cèdre. Sophistiqué et masculin.', '1300.00', '12', 'Dior-Homme-Intense.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('88', '1', 'Dior', 'Sauvage', 'Un parfum aromatique aux notes de bergamote, de poivre de Sichuan et d\'ambre. Sauvage et libre.', '1200.00', '18', 'sauvage.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('89', '1', 'Chanel', 'Bleu de Chanel', 'Un parfum boisé aromatique aux notes de citron, de menthe et de bois de santal. Le parfum de l\'homme libre.', '1300.00', '16', 'Bleu-de-Chanel.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('90', '1', 'Chanel', 'Allure Homme Sport Cologne', 'Une eau de cologne fraîche et vibrante aux notes d\'agrumes, de cèdre et de musc. Sportif et élégant.', '950.00', '18', 'Allure-Homme-Sport-Cologne.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('91', '1', 'Dolce & Gabbana', 'Light Blue Pour Homme', 'Un parfum méditerranéen aux notes de citron, de thym et de bois de cèdre. Fraîcheur italienne.', '1000.00', '15', 'Light-Blue-Pour-Homme.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('92', '1', 'Dolce & Gabbana', 'Light Blue Summer Vibes Pour Homme', 'L\'édition été, plus fraîche et plus pétillante. Notes de citron, de basilic et de bois léger.', '900.00', '16', 'Light-Blue-Summer-Vibes.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('93', '1', 'Tom Ford', 'Ombré Leather', 'Un parfum cuir-épicé aux notes de cuir, de jasmin et de bois de santal. Luxueux et envoûtant.', '2200.00', '8', 'tom-ford-leather.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('95', '1', 'Calvin Klein', 'CK One Shock for Him', 'Un parfum épicé et audacieux. Tête de lavande, clémentine et concombre. Cœur de cardamome, poivre noir et basilic. Fond de tabac, ambre et patchouli. Électrique et addictif.', '550.00', '25', 'ck-one-shock.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('96', '1', 'Valentino', 'Uomo Born in Roma', 'Un parfum boisé épicé aux notes de poivre, de bois de cèdre et de vanille. Bold et italien.', '1100.00', '14', 'valentino.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('97', '1', 'Carolina Herrera', '212 Sexy Men', 'Un parfum oriental aux notes de gingembre, de fleur de violette et de bois de santal. Sensuel et élégant.', '900.00', '15', '212-sexy-men.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('98', '1', 'Creed', 'Aventus', 'Un parfum fruity-boisé aux notes d\'ananas, de bouleau et de musc. Le roi des niche, puissant et unique.', '3500.00', '6', 'Aventus.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('99', '1', 'Gucci', 'Gucci Guilty Pour Homme', 'Un parfum aromatique aux notes de lavande, de citron et de bois de cèdre. Audacieux et sensuel.', '1000.00', '14', 'gucci.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('101', '2', 'Ibraheem Al.Qurashi', 'Pink Diamond Sakura', 'Floral et féminin aux notes de sakura, de pivoine et de bois précieux. Romantique et envoûtant.', '1000.00', '10', 'pink-diamond-sakura.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('103', '2', 'Ibraheem Al.Qurashi', 'Blue Diamond Aqua', 'Version aquatique plus intense aux notes d\'eau de mer, de lavande et de musc. Fraîcheur absolue.', '900.00', '12', 'Blue-Diamond-aqua.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('105', '2', 'Ibraheem Al.Qurashi', 'Grey Pearl Diamond', 'Élégant et sophistiqué aux notes de bois précieux, de musc et d\'ambre gris. Distinction absolue.', '900.00', '12', 'Grey-Pearl-Diamond.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('107', '2', 'Ibraheem Al.Qurashi', 'Black Carbon Diamond', 'Moderne et urbain aux notes de cuir, de bois carbonisé et de patchouli. Caractère affirmé.', '900.00', '12', 'Ibraheem-Al.Qurashi-Black-Carbon-Diamond.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('108', '2', 'Ibraheem Al.Qurashi', 'Black Diamond Incense', 'Encensé et mystérieux aux notes d\'encens, d\'ambre et de bois précieux. Rituels sacrés.', '1000.00', '10', 'Ibraheem-Al.Qurashi-Black-Diamond-Incense.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('109', '2', 'Ibraheem Al.Qurashi', 'Cullinan Diamond', 'Le diamant le plus pur. Notes de musc blanc, d\'ambre et de bois précieux. Luxe absolu.', '1200.00', '8', 'Cullinan-Diamond.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('110', '2', 'Ibraheem Al.Qurashi', 'White Regent Diamond', 'Royal et majestueux aux notes d\'ambrette, de bois de santal et de musc. Noblesse olfactive.', '1000.00', '10', 'white-regent-diamond.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('111', '2', 'Ibraheem Al.Qurashi', 'Nude Coral Diamond', 'Floral et tendre aux notes de rose, de corail et de bois léger. Délicatesse et fraîcheur.', '900.00', '12', 'nude-coral-diamond.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('112', '2', 'Ibraheem Al.Qurashi', 'Purple Heart Diamond', 'Royal et épicé aux notes de safran, de violette et de bois précieux. Courage et élégance.', '900.00', '12', 'purple-heart-diamond.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('113', '2', 'Ibraheem Al.Qurashi', 'Emerald Soul Diamond', 'Boisé et vert aux notes de vétiver, de feuille de tabac et de bois précieux. Âme naturelle.', '900.00', '12', 'Emerald-Soul-Diamond.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('131', '1', 'Giorgio Armani', 'Acqua Di Gio Profondo', 'Eau de Parfum intense aux notes aquatiques et ambrées. Une exploration profonde de la mer Méditerranée.', '120.00', '10', 'Acqua-Di-Gio-Profondo.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('132', '2', 'Ibraheem Al.Qurashi', 'Greek Tobacco', 'Tabac épicé aux notes grecques, boisées et chaleureuses.', '85.00', '10', 'greek-tobacco.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('133', '2', 'Ibraheem Al.Qurashi', 'Brazilian Tobacco', 'Tabac envoûtant aux accents brésiliens, doux et floral.', '85.00', '10', 'Brazilian-Tobacco.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('134', '2', 'Ibraheem Al.Qurashi', 'Spanish Tobacco', 'Tabac corsé aux notes espagnoles, épicées et intenses.', '85.00', '10', 'spanish-tobacco.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('135', '2', 'Ibraheem Al.Qurashi', 'French Tobacco', 'Tabac raffiné aux notes françaises, élégantes et veloutées.', '85.00', '10', 'french-tobacco.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('136', '2', 'Ibraheem Al.Qurashi', 'Arabic Tobacco', 'Tabac oriental aux notes arabes, riches et envoûtantes.', '85.00', '10', 'Arabic-Tobacco.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('137', '2', 'Ibraheem Al.Qurashi', 'Dominican Tobacco', 'Tabac doux aux notes dominicaines, sucrées et boisées.', '85.00', '10', 'Dominican-Tobacco.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('138', '2', 'Ibraheem Al.Qurashi', 'Cuban Tobacco', 'Tabac puissant aux notes cubaines, corsées et charismatiques.', '85.00', '10', 'cuban-tobacco.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('139', '2', 'Ibraheem Al.Qurashi', 'Jamaican Tobacco', 'Tabac tropical aux notes jamaïcaines, fruitées et épicées.', '85.00', '10', 'jamaican-tobacco.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('140', '2', 'Ibraheem Al.Qurashi', 'Mexican Tobacco', 'Tabac épicé aux notes mexicaines, fumées et audacieuses.', '85.00', '10', 'mexicain-tobacco.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('141', '2', 'Ibraheem Al.Qurashi', 'Chasing Waves', 'Fragrance aquatique dynamique, fraîche et enveloppante.', '90.00', '10', 'Chasing-Waves.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('142', '2', 'Ibraheem Al.Qurashi', 'Riviera Sunset', 'Fragrance solaire de la Côte, chaude et lumineuse.', '90.00', '10', 'riviera-sunset.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('143', '2', 'Ibraheem Al.Qurashi', 'Ocean Whisper', 'Fragrance marine délicate, fraîche et apaisante.', '90.00', '10', 'ocean-whisper.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('144', '2', 'Ibraheem Al.Qurashi', 'Red Coral', 'Fragrance florale vibrante, coralienne et raffinée.', '90.00', '10', 'red-Coral.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('145', '2', 'Ibraheem Al.Qurashi', 'Sunrise Melody', 'Fragrance lumineuse du matin, douce et optimiste.', '90.00', '10', 'sunrise-melody.png');
INSERT INTO `products` (`id`, `categorie_id`, `marque`, `nom`, `description`, `prix`, `stock`, `image`) VALUES ('146', '2', 'Ibraheem Al.Qurashi', 'Sea Breeze', 'Fragrance océanique légère, marine et désaltérante.', '90.00', '10', 'sea-breeze.png');

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `statut` varchar(50) NOT NULL DEFAULT 'En attente',
  `adresse_livraison` text,
  `date_commande` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ;

DROP TABLE IF EXISTS `order_details`;
CREATE TABLE `order_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantite` int NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ;

DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `sujet` varchar(100) NOT NULL,
  `contenu` text NOT NULL,
  `lu` tinyint(1) DEFAULT '0',
  `date_created` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ;

DROP TABLE IF EXISTS `wishlist`;
CREATE TABLE `wishlist` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `date_created` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 ;

SET FOREIGN_KEY_CHECKS = 1;
