-- Base de données pour "Spécialité Réunionnaise"
-- Importez ce fichier via phpMyAdmin sur Alwaysdata

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Structure de la table `admin`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `admin` (`username`, `password`) VALUES
('admin', '$2y$10$WkGf3W4b9q7n8mO1TzE6UeXvG2kL0m6R1zF3vG4b5n6mO7p8q9rS2'); -- mdp: admin123!

-- --------------------------------------------------------
-- Structure de la table `produit`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `produit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `categorie` varchar(50) DEFAULT 'Plat',
  `description` text NOT NULL,
  `details` text DEFAULT NULL,
  `prix` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `produit` (`nom`, `categorie`, `description`, `details`, `prix`, `image`) VALUES
('Le Bouchon', 'Amuse-bouche', 'Bouchée vapeur (poulet ou porc).', 'Farce poulet ou porc. Réchauffage : 10-15 min au cuiseur vapeur sans décongélation. Tarifs : 8.00€ les 10 / 20.00€ les 25.', '8.00', '/api/uploads/La_gamme_apéro.webp'),
('Le Samoussa', 'Amuse-bouche', 'Beignet triangulaire croustillant.', 'Farces : porc, poulet, jambon/fromage, surimi ou thon. Cuisson : friture jusqu\'à dorure. Tarifs : 8.00€ les 10 / 20.00€ les 25.', '8.00', '/api/uploads/La_gamme_apéro.webp'),
('Le Nems', 'Amuse-bouche', 'Beignet en rouleau (porc ou poulet).', 'Galette de riz, farce porc ou poulet. Réchauffage : 15-20 min au four à 180°. Tarif : 13.00€ les 10 pièces.', '13.00', '/api/uploads/La_gamme_apéro.webp'),
('Le Bonbon Piment', 'Amuse-bouche', 'Spécialité typique aux pois du cap.', 'Pois du cap, épices et piment (ou sans). Réchauffage : 15 min au four. Tarifs : 8.00€ les 10 / 20.00€ les 25.', '8.00', '/api/uploads/La_gamme_apéro.webp'),
('Rougail Saucisse', 'Plat', 'Plat emblématique de l’île de la Réunion.', 'Saucisses en rondelles, tomates, ail, oignons et épices réunionnaises.\nOptions :\n- Viande uniquement : 9.50€\n- Riz, haricots/lentilles + viande : 12.00€', '12.00', '/api/uploads/rougail_saucisse1.webp'),
('Carry Poulet', 'Plat', 'Morceaux de poulet parfumés aux épices.', 'Poulet, oignons, ail et épices réunionnaises.\nOptions :\n- Viande uniquement : 9.50€\n- Riz, haricots/lentilles + viande : 12.00€', '12.00', '/api/uploads/carry_poulet.webp'),
('Shop Suey', 'Plat', 'Escalope (poulet/porc) et légumes croquants.', 'Escalope accompagnée de carottes, champignons noirs, poivrons, brocolis.\nOptions :\n- Viande uniquement : 9.50€\n- Riz, haricots/lentilles + viande : 12.00€', '12.00', '/api/uploads/Shop_suey_poulet.webp'),
('Carry Porc', 'Plat', 'Porc, curcuma et épices locales.', 'Porc mijoté avec oignons, ail, curcuma et épices.\nOptions :\n- Viande uniquement : 9.50€\n- Riz, haricots/lentilles + viande : 12.00€', '12.00', '/api/uploads/carry_porc.webp'),
('Riz Cantonnais Réunionnais', 'Plat', 'Riz sauté complet aux saveurs locales.', 'Crevettes, jambon, oeufs, champignons, lardons, sauce soja et persil.', '12.00', '/api/uploads/riz_cantonnais.webp'),
('Zembrocal', 'Plat', 'Riz jaune traditionnel au curcuma.', 'Riz jaune, curcuma, pomme de terre et divers épices réunionnaises.', '5.00', '/api/uploads/zembrocal_pomme_de_terre.webp');

-- --------------------------------------------------------
-- Structure de la table `galerie`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `galerie` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `url` varchar(255) NOT NULL,
  `titre` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `galerie` (`url`, `titre`) VALUES
('/api/uploads/La_gamme_apéro.webp', 'Amuses-bouches'),
('/api/uploads/rougail_saucisse1.webp', 'Rougail Saucisse'),
('/api/uploads/carry_poulet.webp', 'Carry Poulet'),
('/api/uploads/Shop_suey_poulet.webp', 'Shop Suey'),
('/api/uploads/carry_porc.webp', 'Carry Porc'),
('/api/uploads/riz_cantonnais.webp', 'Riz Cantonnais'),
('/api/uploads/zembrocal_pomme_de_terre.webp', 'Zembrocal');

COMMIT;
