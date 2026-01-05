-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 05 jan. 2026 à 22:50
-- Version du serveur : 10.4.22-MariaDB
-- Version de PHP : 8.0.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `dbecom`
--

-- --------------------------------------------------------

--
-- Structure de la table `articles`
--

CREATE TABLE `articles` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `prix` int(10) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `articles`
--

INSERT INTO `articles` (`id`, `nom`, `type`, `prix`, `description`, `photo`) VALUES
(1, 'lave-linge Sum', 'Electroménager', 100000, 'Lave-linge de marque Samsung, couleur beige, dhauteur 1m 20 de largeur 45cm. Une capacité de plus de 15 linges à la fois.', '417.jpg'),
(2, 'Chemise F', 'Vetement', 15000, 'chémise de marque francaise de la maison du cartier, de couleur bleu ciel tinté du Linde, une taille de 43. Cette chemise feminine est très jolie couplé avec nos chosir de marque nike.  ', '2.jpg'),
(3, 'Cuisinière red', 'Electroménager', 95000, 'Cuisinière de marque LG de couleur très spéciale « rouge », plusieurs pose cuisine.  Avec une fourre de cuisson de moins de 45mn, avec une surface de 74x45cm.', '412.jpg'),
(4, 'Machine jus_phil', 'Electroménager', 30000, 'Moteur de jus de marque Philipe de couleur grise/noire. .C’est une machine de qualité très supérieure.', '47.jpg'),
(5, 'Congelateur Samblan', 'Electroménager', 150000, 'Congelateur de marque Samsung de couleur blanche, plusieurs étagères.  Avec une hauteur de 1m60 sur une largeur de 60cm.', '416.jpg'),
(6, 'Congelateur Gencri', 'Electroménager', 180000, 'Congelateur de marque Super général de couleur crise, plusieurs étagères.  Avec une hauteur de 1m30 sur une largeur de 60cm.', '414.jpg'),
(7, 'Machine_café_Finz', 'Electroménager', 70000, 'Machine à café de marque Finzi, de couleur noire. C’est une machine de qualité très supérieure.', '42.jpg'),
(8, 'Machine_café_SG', 'Electroménager', 85000, 'Machine à café de marque SG, de couleur beige. C’est une machine de qualité très supérieure.', '45.jpg'),
(9, 'Machine_café_PH', 'Electroménager', 95000, 'Machine à café de marque PH, de couleur noire/beige. C’est une machine de qualité très supérieure.', '43.jpg'),
(10, 'Microonde_phil', 'Electroménager', 50000, 'Microonde de marque Philipe de couleur noire avec une température avoisinant le 150 degrés. . C’est une machine de qualité très supérieure.', '410.jpg'),
(11, 'Machine jus_Sg', 'Electroménager', 30000, 'Moteur de jus de marque super g. de couleur grise. .C’est une machine de qualité très supérieure.', '48.jpg'),
(12, 'HP Pavillon', 'Electronique', 275000, 'HP Pavillon, est un laptop de marque HP, avec une configuration de core i3 2x3.0GH de processeur, de 4G de RAM, de Carte graphique HD 8210, de  Microsoft Windows OS', '311.jpg'),
(13, 'HP Best red', 'Electronique', 300000, 'HP Best red, est un laptop de marque HP, avec une configuration de core i3 2x3.0GH de processeur, de 4G de RAM, de Carte graphique HD 8210, de  Microsoft Windows OS,plus sac red, souris wifi offertent', '39.jpg'),
(14, 'DEll Inspiron ', 'Electronique', 290000, 'DEll Inspiron, est un laptop de marque DELL, avec une configuration de core i3-5379 3.0GH de processeur, de 4G de RAM, de Carte graphique HD 8210, de  Microsoft Windows OS', '313.jpg'),
(15, 'Mac Book R ', 'Electronique', 400000, 'Mac Book R, est un laptop de marque Machin Tok  , avec une configuration de core i3-5379 3.4GH de processeur, de 6G de RAM, de Carte graphique HD 8210, de  Ma OS', '310.jpg'),
(16, 'Samsung S6', 'Electronique', 300000, 'Samsung S6, est un phone de marque Samsung , avec une configuration de  1.4GH de processeur, de 4G de RAM, une résolution HD dernière génération, andoide iOS S41', '316.jpg'),
(17, 'Windows surface', 'Electronique', 400000, 'windows surface, est une tablette de marque Microsoft windows , avec une configuration de  2.5GH de processeur, de 4G de RAM, une résolution HD dernière génération, andoide iOS S41', '315.jpg'),
(18, 'Le Lynx', 'Joué', 40000, 'le lyns est le joué adoré des petits enfants, très démarqué des autres joués sur le marché.multicolore jeux et autres option à découvrir', '51.jpg'),
(19, 'La température de la neige', 'Joué', 50000, 'La température de la neige est le joué par excellence des petits amoureux de la neige. des petits enfants, un joué très special par sa simplicité et facilité.', '58.jpg'),
(20, 'Voile', 'Vetement', 60000, 'cette voile de marque espagnole de la maison Zara. Sa couleur régné très spéciale, cest une voile très apprécié par les africaine principalement l’afrique de louest ', '4.jpg'),
(21, 'Pull bébé', 'Vetement', 10000, 'un habit pour bébé fait maison, spécialement cousis par les tricoteuses française de la région val de roi. Très pratique et de préférence pour l’hiver', '3.jpg'),
(22, 'Table TV Bl', 'Meuble', 400000, 'cette table de télé est meuble construit avec du bois rouge de qualité supérieure. Sa couleur blanche frappante est survolée de vernie d’origine italienne. Marque très appréciés par nos clients fidèle.', '619.jpg'),
(23, 'Table TV Blgr', 'Meuble', 450000, 'cest une tablee de télé de marque malaisienne est fabriqué avec du bois rouge de qualité supérieure. Sa couleur blanche teinté dune vernie de couleur spéciale. Marque très appréciés par nos clients fidèle.', '64.jpg'),
(24, 'Armoire Bl', 'Meuble', 100000, 'armoire de marque turque, créer avec du bois rouge de qualité supérieure sans la moindre fig. sa couleur beige reflète loriginalité du bois. Les tiroirs sont ajusté à votre guise.', '614.jpg'),
(25, 'Armoire Be', 'Meuble', 90000, 'armoire de marque Belge, créer avec du bois rouge de qualité supérieure sans la moindre fig. sa couleur crise reflète loriginalité du bois. Les tiroirs sont ajusté à votre guise.', '620.jpg'),
(26, 'Teeshort', 'Vetement', 30000, 'ce teeshort est un vêtement d’origine américaine de la marque levis. Sa couleur bleu très spéciale, avec le nom de la marque sur la partie poitrine sur un fond blan. Colle o. une taille de 60. ', '1.jpg'),
(27, 'lave-linge LG', 'Electroménager', 150000, 'Lave-linge de marque LG, couleur noire, d hauteur 1m 20 de largeur 60cm. Une capacité de plus de 20 linges à la fois.', '418.jpg'),
(28, 'lave-linge mSum', 'Electroménager', 90000, 'Lave-linge de marque Samsung, couleur blanche, d’hauteur 1m 10 de largeur 40cm. Une capacité de plus de 10 linges à la fois.', '419.jpg'),
(29, 'Mikamo', 'Joué', 40000, 'Mikamo est le joué special dediés aux petites filles, un joué de rapidité mais très special par sa simplicité et facilité. Mais interdit aux petits gargons', '59.jpg'),
(30, 'Cuisinière blac', 'Electroménager', 85000, 'Cuisinière de marque Samsung de couleur noire, plusieurs pose cuisine.  Avec une fourre de cuisson de moins de 60mn, avec une surface de 60x40cm.', '413.jpg'),
(31, 'Congelateur philiblan', 'Electroménager', 180000, 'Congelateur de marque Philip de couleur blanche avec inerieur bleu, plusieurs étagères.  Avec une hauteur de 1m70 sur une largeur de 60cm.', '415.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

CREATE TABLE `clients` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `ville` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `passwrd` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_client` int(10) UNSIGNED NOT NULL,
  `date_commande` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `ligne_commandes`
--

CREATE TABLE `ligne_commandes` (
  `id_commande` int(10) UNSIGNED NOT NULL,
  `id_article` int(10) UNSIGNED NOT NULL,
  `quantite` int(10) UNSIGNED NOT NULL,
  `total` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_commandes_client` (`id_client`);

--
-- Index pour la table `ligne_commandes`
--
ALTER TABLE `ligne_commandes`
  ADD PRIMARY KEY (`id_commande`,`id_article`),
  ADD KEY `fk_ligne_article` (`id_article`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT pour la table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `fk_commandes_client` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `ligne_commandes`
--
ALTER TABLE `ligne_commandes`
  ADD CONSTRAINT `fk_ligne_article` FOREIGN KEY (`id_article`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ligne_commande` FOREIGN KEY (`id_commande`) REFERENCES `commandes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
