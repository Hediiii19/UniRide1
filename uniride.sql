-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 29 nov. 2026 à 17:45
-- Version du serveur : 10.11.19-MariaDB
-- Version de PHP : 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `uniride`
--

-- --------------------------------------------------------

--
-- Structure de la table `avis`
--

CREATE TABLE `avis` (
  `id_avis` int(10) UNSIGNED NOT NULL,
  `note` tinyint(3) UNSIGNED NOT NULL,
  `commentaire` text DEFAULT NULL,
  `date_avis` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_reservation` int(10) UNSIGNED NOT NULL
) ;

--
-- Déchargement des données de la table `avis`
--

INSERT INTO `avis` (`id_avis`, `note`, `commentaire`, `date_avis`, `id_reservation`) VALUES
(1, 5, 'Conducteur ponctuel et trajet agreable. Merci !', '2026-11-29 15:53:35', 3),
(2, 5, 'Trajet agreable et conducteur ponctuel.', '2026-11-29 16:37:26', 4),
(3, 4, 'Bonne experience, merci pour le covoiturage.', '2026-11-29 16:37:26', 5);

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

CREATE TABLE `reservation` (
  `id_reservation` int(10) UNSIGNED NOT NULL,
  `nb_places` tinyint(3) UNSIGNED NOT NULL,
  `statut` enum('en_attente','acceptee','refusee','annulee','terminee') NOT NULL DEFAULT 'en_attente',
  `id_trajet` int(10) UNSIGNED NOT NULL,
  `id_utilisateur` int(10) UNSIGNED NOT NULL,
  `date_reservation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`id_reservation`, `nb_places`, `statut`, `id_trajet`, `id_utilisateur`, `date_reservation`) VALUES
(1, 1, 'acceptee', 1, 2, '2026-11-29 15:53:35'),
(2, 1, 'en_attente', 2, 3, '2026-11-29 15:53:35'),
(3, 1, 'terminee', 4, 4, '2026-11-29 15:53:35'),
(4, 1, 'terminee', 5, 2, '2026-11-29 16:37:26'),
(5, 1, 'terminee', 6, 3, '2026-11-29 16:37:26'),
(6, 1, 'en_attente', 7, 1, '2026-11-29 16:37:26'),
(7, 1, 'acceptee', 8, 2, '2026-11-29 16:37:26'),
(8, 1, 'en_attente', 9, 4, '2026-11-29 16:37:26');

-- --------------------------------------------------------

--
-- Structure de la table `trajet`
--

CREATE TABLE `trajet` (
  `id_trajet` int(10) UNSIGNED NOT NULL,
  `ville_depart` varchar(150) NOT NULL,
  `ville_arrivee` varchar(150) NOT NULL,
  `date_trajet` date NOT NULL,
  `heure_depart` time NOT NULL,
  `places_disponibles` tinyint(3) UNSIGNED NOT NULL,
  `prix` decimal(8,2) NOT NULL DEFAULT 0.00,
  `statut` enum('ouvert','annule','termine') NOT NULL DEFAULT 'ouvert',
  `id_utilisateur` int(10) UNSIGNED NOT NULL,
  `id_vehicule` int(10) UNSIGNED NOT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `trajet`
--

INSERT INTO `trajet` (`id_trajet`, `ville_depart`, `ville_arrivee`, `date_trajet`, `heure_depart`, `places_disponibles`, `prix`, `statut`, `id_utilisateur`, `id_vehicule`, `date_creation`) VALUES
(1, 'Monastir', 'Sousse', '2026-11-30', '07:30:00', 3, 5.00, 'ouvert', 1, 1, '2026-11-29 15:53:35'),
(2, 'Sousse', 'Monastir', '2026-12-01', '08:00:00', 2, 4.00, 'ouvert', 2, 2, '2026-11-29 15:53:35'),
(3, 'Mahdia', 'Monastir', '2026-12-02', '06:45:00', 3, 6.00, 'ouvert', 3, 3, '2026-11-29 15:53:35'),
(4, 'Monastir', 'Tunis', '2026-11-22', '09:00:00', 0, 18.00, 'termine', 1, 1, '2026-11-29 15:53:35'),
(5, 'Sousse', 'Tunis', '2026-11-25', '08:00:00', 0, 15.00, 'termine', 1, 1, '2026-11-29 16:37:26'),
(6, 'Monastir', 'Mahdia', '2026-11-26', '17:30:00', 0, 5.00, 'termine', 2, 2, '2026-11-29 16:37:26'),
(7, 'Sfax', 'Sousse', '2026-12-03', '07:15:00', 3, 12.00, 'ouvert', 3, 3, '2026-11-29 16:37:26'),
(8, 'Monastir', 'Sfax', '2026-12-04', '09:00:00', 3, 14.00, 'ouvert', 4, 4, '2026-11-29 16:37:26'),
(9, 'Tunis', 'Monastir', '2026-12-05', '16:00:00', 2, 18.00, 'ouvert', 1, 1, '2026-11-29 16:37:26');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id_utilisateur` int(10) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `telephone` varchar(30) DEFAULT NULL,
  `role` enum('etudiant','admin') NOT NULL DEFAULT 'etudiant',
  `statut` enum('en_attente','actif','suspendu') NOT NULL DEFAULT 'en_attente',
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_utilisateur`, `nom`, `prenom`, `email`, `mot_de_passe`, `telephone`, `role`, `statut`, `date_inscription`) VALUES
(1, 'Ben Salem', 'Ahmed', 'ahmed.bensalem@univ.tn', '$2y$12$D8jqLc9pP.lorfLAlxxb9OJEELDJJ/ygx8x5TK/J.40jcs1Rr1.PW', '22111222', 'etudiant', 'actif', '2026-11-29 15:53:35'),
(2, 'Trabelsi', 'Meriem', 'meriem.trabelsi@univ.tn', '$2y$12$D8jqLc9pP.lorfLAlxxb9OJEELDJJ/ygx8x5TK/J.40jcs1Rr1.PW', '22333444', 'etudiant', 'actif', '2026-11-29 15:53:35'),
(3, 'Gharbi', 'Youssef', 'youssef.gharbi@univ.tn', '$2y$12$D8jqLc9pP.lorfLAlxxb9OJEELDJJ/ygx8x5TK/J.40jcs1Rr1.PW', '55666777', 'etudiant', 'actif', '2026-11-29 15:53:35'),
(4, 'Mansouri', 'Salma', 'salma.mansouri@univ.tn', '$2y$12$D8jqLc9pP.lorfLAlxxb9OJEELDJJ/ygx8x5TK/J.40jcs1Rr1.PW', '99888777', 'etudiant', 'actif', '2026-11-29 15:53:35'),
(5, 'Admin', 'UniRide', 'admin@uniride.tn', '$2y$12$D8jqLc9pP.lorfLAlxxb9OJEELDJJ/ygx8x5TK/J.40jcs1Rr1.PW', NULL, 'admin', 'actif', '2026-11-29 15:53:35');

-- --------------------------------------------------------

--
-- Structure de la table `vehicule`
--

CREATE TABLE `vehicule` (
  `id_vehicule` int(10) UNSIGNED NOT NULL,
  `marque` varchar(100) NOT NULL,
  `modele` varchar(100) NOT NULL,
  `couleur` varchar(60) DEFAULT NULL,
  `nb_places` tinyint(3) UNSIGNED NOT NULL,
  `id_utilisateur` int(10) UNSIGNED NOT NULL
) ;

--
-- Déchargement des données de la table `vehicule`
--

INSERT INTO `vehicule` (`id_vehicule`, `marque`, `modele`, `couleur`, `nb_places`, `id_utilisateur`) VALUES
(1, 'Peugeot', '208', 'Blanc', 5, 1),
(2, 'Renault', 'Clio 4', 'Gris', 5, 2),
(3, 'Volkswagen', 'Polo', 'Noir', 5, 3),
(4, 'Hyundai', 'i20', 'Rouge', 5, 4);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `avis`
--
ALTER TABLE `avis`
  ADD PRIMARY KEY (`id_avis`),
  ADD UNIQUE KEY `uq_avis_reservation` (`id_reservation`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id_reservation`),
  ADD KEY `idx_reservation_utilisateur` (`id_utilisateur`),
  ADD KEY `idx_reservation_trajet` (`id_trajet`);

--
-- Index pour la table `trajet`
--
ALTER TABLE `trajet`
  ADD PRIMARY KEY (`id_trajet`),
  ADD KEY `fk_trajet_utilisateur` (`id_utilisateur`),
  ADD KEY `fk_trajet_vehicule` (`id_vehicule`),
  ADD KEY `idx_trajet_recherche` (`statut`,`date_trajet`,`ville_depart`,`ville_arrivee`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `vehicule`
--
ALTER TABLE `vehicule`
  ADD PRIMARY KEY (`id_vehicule`),
  ADD KEY `fk_vehicule_utilisateur` (`id_utilisateur`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `avis`
--
ALTER TABLE `avis`
  MODIFY `id_avis` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `id_reservation` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `trajet`
--
ALTER TABLE `trajet`
  MODIFY `id_trajet` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id_utilisateur` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `vehicule`
--
ALTER TABLE `vehicule`
  MODIFY `id_vehicule` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `avis`
--
ALTER TABLE `avis`
  ADD CONSTRAINT `fk_avis_reservation` FOREIGN KEY (`id_reservation`) REFERENCES `reservation` (`id_reservation`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `fk_reservation_trajet` FOREIGN KEY (`id_trajet`) REFERENCES `trajet` (`id_trajet`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reservation_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `trajet`
--
ALTER TABLE `trajet`
  ADD CONSTRAINT `fk_trajet_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`),
  ADD CONSTRAINT `fk_trajet_vehicule` FOREIGN KEY (`id_vehicule`) REFERENCES `vehicule` (`id_vehicule`);

--
-- Contraintes pour la table `vehicule`
--
ALTER TABLE `vehicule`
  ADD CONSTRAINT `fk_vehicule_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
