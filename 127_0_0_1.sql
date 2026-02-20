-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 20 fév. 2026 à 21:18
-- Version du serveur : 8.0.31
-- Version de PHP : 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `bd_epp_2024`
--
CREATE DATABASE IF NOT EXISTS `bd_epp_2024` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `bd_epp_2024`;

-- --------------------------------------------------------

--
-- Structure de la table `chauffeur`
--

DROP TABLE IF EXISTS `chauffeur`;
CREATE TABLE IF NOT EXISTS `chauffeur` (
  `chauffeur_id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `prenoms` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `sexe` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `disponible` tinyint(1) NOT NULL,
  PRIMARY KEY (`chauffeur_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `chauffeur`
--

INSERT INTO `chauffeur` (`chauffeur_id`, `nom`, `prenoms`, `telephone`, `sexe`, `disponible`) VALUES
(1, 'KAKA', 'bobo', '+22929283838', 'masculin', 1),
(2, 'BEBE', 'BABA', '+22992929292', 'masculin', 0);

-- --------------------------------------------------------

--
-- Structure de la table `course`
--

DROP TABLE IF EXISTS `course`;
CREATE TABLE IF NOT EXISTS `course` (
  `id` int NOT NULL AUTO_INCREMENT,
  `point_depart` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `point_arrivee` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `date_heure` datetime NOT NULL,
  `id_chauffeur` int NOT NULL,
  `statut` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'en attente',
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `course`
--

INSERT INTO `course` (`id`, `point_depart`, `point_arrivee`, `date_heure`, `id_chauffeur`, `statut`, `image`) VALUES
(7, 'Porto-novo', 'Cotonou', '2026-02-20 11:16:00', 2, 'en cours', 'images/2026-02-20-08-14-26.png'),
(8, 'Lycée Behanzin', 'lycée Toffa', '2026-02-21 13:19:00', 1, 'en attente', 'images/2026-02-20-08-15-37.jpg'),
(9, 'AKPAKPA ', 'Fidjossè', '2026-02-20 12:19:00', 1, 'en attente', 'images/2026-02-20-08-17-12.jpg'),
(6, 'Cotonou', 'yamousoko', '2026-02-20 12:13:00', 2, 'en attente', 'images/2026-02-20-08-13-32.jpeg'),
(10, 'AKPAKPA', 'Fidjossè', '2026-02-20 11:31:00', 1, 'en cours', 'images/2026-02-20-08-30-34.jpeg'),
(11, 'Cotonou', 'yamousoko', '2026-02-20 13:42:00', 0, 'en attente', NULL),
(12, '1', '2', '2026-02-20 11:42:00', 0, 'en attente', NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
