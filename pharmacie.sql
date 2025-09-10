-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 06 mars 2024 à 16:54
-- Version du serveur :  10.4.11-MariaDB
-- Version de PHP : 7.4.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `pharmacie`
--

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `id_categorie` int(11) NOT NULL,
  `descr_categorie` varchar(100) NOT NULL,
  `Statut` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id_categorie`, `descr_categorie`, `Statut`) VALUES
(1, 'Directeur Général', 1),
(3, 'Pharmacien', 1),
(4, 'Pharma2', 0),
(5, 'Pharma4', 1),
(6, '', 0);

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `id_client` int(11) NOT NULL,
  `nom` varchar(30) NOT NULL,
  `prenom` varchar(30) NOT NULL,
  `adresse` varchar(30) NOT NULL,
  `telephone` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id_client`, `nom`, `prenom`, `adresse`, `telephone`) VALUES
(2, 'Nderagakura', 'Alain Charbel', 'ok', 0),
(7, 'Claude', 'Ininahazwe', 'ok', 9799848),
(12, 'UWIMANA', 'Arthur', 'ok', 1234567);

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

CREATE TABLE `produit` (
  `id_produit` int(11) NOT NULL,
  `nom` varchar(30) NOT NULL,
  `qte` int(30) NOT NULL,
  `prix_achat` int(11) NOT NULL,
  `prix_vente` int(11) NOT NULL,
  `date_expiration` varchar(30) NOT NULL,
  `date_insertion` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`id_produit`, `nom`, `qte`, `prix_achat`, `prix_vente`, `date_expiration`, `date_insertion`) VALUES
(1, 'Amodiaquine', 2, 3000, 5000, '2024-02-13', '2024-02-13'),
(2, 'Quinine', 4, 4000, 7000, '2024-02-13', '2024-02-13');

-- --------------------------------------------------------

--
-- Structure de la table `produit_sortie`
--

CREATE TABLE `produit_sortie` (
  `id_produit_sorti` int(11) NOT NULL,
  `id_produit` int(11) NOT NULL,
  `date_insertion` varchar(30) NOT NULL,
  `id_user` int(11) NOT NULL,
  `Qte` int(11) NOT NULL,
  `Montant_tot` int(11) NOT NULL,
  `id_client` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `produit_sortie`
--

INSERT INTO `produit_sortie` (`id_produit_sorti`, `id_produit`, `date_insertion`, `id_user`, `Qte`, `Montant_tot`, `id_client`) VALUES
(1, 1, '2024-03-06', 7, 2, 10000, 2),
(2, 2, '2024-03-06', 7, 4, 28000, 2);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id_utilisateur` int(11) NOT NULL,
  `nom` varchar(30) NOT NULL,
  `prenom` varchar(30) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(8) NOT NULL,
  `adresse` varchar(30) NOT NULL,
  `statut` tinyint(2) NOT NULL,
  `categorie` smallint(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_utilisateur`, `nom`, `prenom`, `username`, `password`, `adresse`, `statut`, `categorie`) VALUES
(4, 'Nderagakura', 'Alain Charbel', '', '', 'ok', 0, 1),
(5, 'Claude', 'Ininahazwe', '', '', 'ok', 0, 2),
(7, 'Nderagakura', 'Alain Charbel', 'charbel@mediabox.bi', '12345', 'ok', 1, 1),
(9, 'Uwimana', 'Arthur', 'Arthur', '12345', 'Bwiza', 1, 1);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id_categorie`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id_client`);

--
-- Index pour la table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`id_produit`);

--
-- Index pour la table `produit_sortie`
--
ALTER TABLE `produit_sortie`
  ADD PRIMARY KEY (`id_produit_sorti`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id_utilisateur`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id_categorie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `client`
--
ALTER TABLE `client`
  MODIFY `id_client` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `produit`
--
ALTER TABLE `produit`
  MODIFY `id_produit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `produit_sortie`
--
ALTER TABLE `produit_sortie`
  MODIFY `id_produit_sorti` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
