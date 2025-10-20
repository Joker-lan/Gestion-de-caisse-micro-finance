-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 02 fév. 2024 à 13:05
-- Version du serveur : 11.4.0-MariaDB
-- Version de PHP : 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestionmicro`
--

-- --------------------------------------------------------

--
-- Structure de la table `caissejunior`
--

DROP TABLE IF EXISTS `caissejunior`;
CREATE TABLE IF NOT EXISTS `caissejunior` (
  `CodeJunior` varchar(8) NOT NULL,
  `NomJunior` varchar(32) NOT NULL,
  `PasswordJunior` varchar(32) NOT NULL,
  PRIMARY KEY (`CodeJunior`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `caissejunior`
--

INSERT INTO `caissejunior` (`CodeJunior`, `NomJunior`, `PasswordJunior`) VALUES
('J0001C1', 'Emmanuella ', '1234');

-- --------------------------------------------------------

--
-- Structure de la table `caissesenior`
--

DROP TABLE IF EXISTS `caissesenior`;
CREATE TABLE IF NOT EXISTS `caissesenior` (
  `codeSenior` varchar(32) NOT NULL,
  `nomSenior` varchar(32) NOT NULL,
  `passwordSenior` varchar(32) NOT NULL,
  PRIMARY KEY (`codeSenior`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte`
--

DROP TABLE IF EXISTS `compte`;
CREATE TABLE IF NOT EXISTS `compte` (
  `numCompte` int(11) NOT NULL,
  `Solde` float NOT NULL,
  `nomClient` varchar(64) NOT NULL,
  `emailClient` varchar(32) NOT NULL,
  PRIMARY KEY (`numCompte`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `compte`
--

INSERT INTO `compte` (`numCompte`, `Solde`, `nomClient`, `emailClient`) VALUES
(111111234, 2657880, 'Nasser Massou', 'massounasser13@gmail.com'),
(111111432, 524000, 'Oceane Kumela', 'okumelanya@gmail.com'),
(112233445, 2657880, 'Garcole Ryu', 'garcoleryu@gmail.com'),
(120923346, 267375000000, 'Bama Paul', 'paulbama@gmail.com'),
(120934890, 11387.5, 'Valdez Kengne', 'kengneval@gmail.com'),
(123409236, 356839000000, 'Perruchon Lapierre', 'lapierre44@gmail.com'),
(123456091, 23458900, 'Dine Dinausore', 'dindin@gmail.com'),
(223300997, 2233420000, 'Bill Jean', 'jeanbill23@gmail.com'),
(224455667, 123456, 'Justin Yodja ', 'justinyodj12@gmail.com'),
(230956782, 12637900, 'Verouchka Bine', 'bineverouch@gmail.com'),
(234509613, 473939000000000, 'Nlend II', 'nlend2@gmail.com'),
(234567856, 11238900, 'Kal Drogo', 'drogo2@gmail.com'),
(234567890, 2345270000, 'Willy Sande', 'willysande@gmail.com'),
(236789114, 764840000, 'Djantou Rihanne', 'rihanne26@gmail.com'),
(555555678, 100000, 'LN Jules', 'arnoldlandre6@gmail.com'),
(999993456, 3456290000, 'Kodoce Julie', 'Jul3@gmail.com'),
(999999111, 345679, 'Landre Nana', 'landrenana88@gmail.com');

-- --------------------------------------------------------

--
-- Structure de la table `devis`
--

DROP TABLE IF EXISTS `devis`;
CREATE TABLE IF NOT EXISTS `devis` (
  `id_devis` int(11) NOT NULL AUTO_INCREMENT,
  `Nom_Exp` varchar(32) NOT NULL,
  `Email_Exp` varchar(32) NOT NULL,
  `Service` varchar(32) NOT NULL,
  `Message` varchar(256) NOT NULL,
  PRIMARY KEY (`id_devis`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `devis`
--

INSERT INTO `devis` (`id_devis`, `Nom_Exp`, `Email_Exp`, `Service`, `Message`) VALUES
(1, 'Nana', 'arnold@gmail.com', 'jsjwn', 'kijjh');

-- --------------------------------------------------------

--
-- Structure de la table `transaction`
--

DROP TABLE IF EXISTS `transaction`;
CREATE TABLE IF NOT EXISTS `transaction` (
  `idTransaction` int(11) NOT NULL AUTO_INCREMENT,
  `numCompte` int(11) NOT NULL,
  `nomClient` varchar(32) NOT NULL,
  `emailClient` varchar(32) NOT NULL,
  `Date` date NOT NULL,
  `TypeTransaction` varchar(32) NOT NULL,
  PRIMARY KEY (`idTransaction`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `visiteur`
--

DROP TABLE IF EXISTS `visiteur`;
CREATE TABLE IF NOT EXISTS `visiteur` (
  `Id_Visteur` int(11) NOT NULL AUTO_INCREMENT,
  `Nom` varchar(64) NOT NULL,
  `Email` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `Password` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `CodeRecup` varchar(32) NOT NULL,
  PRIMARY KEY (`Id_Visteur`),
  UNIQUE KEY `Nom` (`Nom`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `visiteur`
--

INSERT INTO `visiteur` (`Id_Visteur`, `Nom`, `Email`, `Password`, `CodeRecup`) VALUES
(8, 'landre', 'landrenana88@gmail.com', '$2y$10$lVbU/Uw.mcquik4eIb2oeedyWPrRlL7XIWbaoIDkHagX4XD4wbAh2', 'JE8');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
