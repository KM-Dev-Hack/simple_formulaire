-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : mar. 24 fév. 2026 à 14:33
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `formulaire`
--

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `prenom`, `age`, `email`, `password`, `date_creation`) VALUES
(1, 'Kone', 'Matche', 23, 'konematche052@gmail.com', '$2y$10$SDNaf/y.uNhp5xi0on.wtu1LEqF46wZ.mHysqC6yzgAKZ6d9diee.', '2026-02-22 22:14:42'),
(2, 'Bamba', 'Alassane', 21, 'bambaalassane225@gmail.com', '$2y$10$64vHxYddV9Y3SrNUnGvp2O40ctXuHMW6eskafYZAP63WhaFSzJ4Gy', '2026-02-22 22:18:09'),
(3, 'Bamba', 'Karamoko', 25, 'bambakaramoko45@gmail.com', '$2y$10$/ZTExBFkVngqWYbu/9zwzuGFUbqdhuSX7ihzjLUx8kbOrVMnwnwsa', '2026-02-23 09:54:35'),
(4, 'Sekongo', 'Souleymane', 25, 'sekongosouleymane@gmail.com', '$2y$10$WtZqw6wEX81wie.niqK9XOBkSqPhemPb9ODfqZeyl2WEVIMFYPQiu', '2026-02-23 13:05:36');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
