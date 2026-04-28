-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 18, 2025 at 01:09 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `agence_immo`
--

-- --------------------------------------------------------

--
-- Table structure for table `biens`
--

CREATE TABLE `biens` (
  `id` int NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `prix` int NOT NULL,
  `surface` int NOT NULL,
  `nombrePieces` int NOT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ville` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codePostal` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `datePublication` datetime NOT NULL,
  `vendu` tinyint(1) NOT NULL DEFAULT '0',
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `biens`
--

INSERT INTO `biens` (`id`, `titre`, `description`, `prix`, `surface`, `nombrePieces`, `adresse`, `ville`, `codePostal`, `datePublication`, `vendu`, `slug`) VALUES
(1, 'Appartement Boulevard Vauban', 'Grand appartement situé en plein cœur du quartier Vauban !', 350000, 110, 4, '5 Boulevard Vauban', 'Lille', '59000', '2025-03-19 21:34:00', 0, 'vauban'),
(2, 'Villa Merignies', 'Villa situé en plein milieu du golf de Mérignies', 650000, 150, 8, '10 Avenue du Golf', 'Mérignies', '59710', '2025-03-23 02:11:09', 0, 'merignies'),
(3, 'Appartement lumineux centre-ville', 'Bel appartement rénové avec vue sur la Grand-Place !', 250000, 75, 3, '12 Rue de la Monnaie', 'Lille', '59000', '2025-03-25 17:27:30', 0, 'grandplace'),
(4, 'Maison familiale à Lambersart', 'Grande maison avec jardin, idéale pour une famille.', 350000, 150, 5, '45 Avenue de la Liberté', 'Lambersart', '59130', '2025-03-25 17:28:42', 0, 'lambersart'),
(5, 'Studio étudiant Villeneuve-d\'Ascq', 'Petit studio proche des universités.', 80000, 25, 2, '3 Rue des Étudiants', 'Villeneuve-d\'Ascq', '59650', '2025-03-25 17:37:36', 0, 'vda'),
(6, 'Appartement moderne à Roubaix', 'Appartement avec terrasse et parking.', 185000, 60, 2, '22 Boulevard de la République', 'Roubaix', '59100', '2025-03-25 17:38:24', 0, 'roubaix'),
(7, 'Maison de ville à Tourcoing', 'Maison mitoyenne avec garage.', 220000, 90, 5, '8 Rue du Général Leclerc', 'Tourcoing', '59200', '2025-03-25 17:39:33', 1, 'tourcoing'),
(8, 'Appartement chic à Lille', 'Appartement spacieux situé dans le Vieux-Lille.', 350000, 100, 5, '5 Rue Saint-André', 'Lille', '59000', '2025-03-25 17:40:40', 0, 'vieuxlille'),
(9, 'Appartement République Lille', 'Appartement élégant proche de la station de métro République-Beaux-Arts.', 280000, 80, 3, '18 Boulevard de la Liberté', 'Lille', '59000', '2025-03-25 21:17:14', 0, 'republique'),
(10, 'Maison contemporaine Lomme', 'Maison récente avec terrasse et parking.', 310000, 110, 5, '6 Rue des Fusillés', 'Lomme', '59160', '2025-03-25 21:18:18', 0, 'lomme'),
(11, 'Appartement Mons-en-Baroeul', 'Grand appartement familial.', 240000, 90, 4, '12 Avenue Robert Schuman', 'Mons-en-Baroeul', '59370', '2025-03-25 21:20:22', 0, 'mons'),
(12, 'Maison Wasquehal', 'Maison ancienne situé à Wasquehal', 460000, 160, 6, '25 Rue Jean Jaurès', 'Wasquehal', '59290', '2025-03-25 21:21:42', 0, 'wasquehal'),
(13, 'Maison Seclin', 'Maison lumineuse avec extension et jardin', 330000, 120, 5, '14 Rue Pierre Brossolette', 'Seclin', '59113', '2025-03-25 21:22:46', 0, 'seclin'),
(14, 'Appartement neuf Euratech', 'Appartement moderne dans le quartier Euratech.', 260000, 70, 3, '20 Rue du Port', 'Lille', '59000', '2025-03-25 21:23:34', 1, 'euratech'),
(15, 'Maison Ronchin', 'Maison pratique avec petit jardin.', 200000, 85, 4, '7 Rue Pasteur', 'Ronchin', '59790', '2025-03-25 21:24:25', 0, 'ronchin'),
(16, 'Studio Saint-Maurice', 'Studio élégant dans un quartier calme.', 120000, 35, 3, '11 Rue Saint-Maurice\'', 'Lille', '59000', '2025-03-25 21:25:16', 0, 'saintmaurice'),
(17, 'Appartement Wattignies', 'Appartement avec grande terrasse ensoleillée.', 230000, 75, 3, '5 Rue du Général de Gaulle', 'Wattignies', '59139', '2025-03-25 21:26:11', 0, 'wattignies'),
(18, 'Maison Lesquin', 'Maison unique avec design moderne.', 500000, 180, 6, '16 Rue Faidherbe', 'Lesquin', '59810', '2025-03-25 21:26:58', 0, 'lesquin');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sujet` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_soumission` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `nom`, `email`, `sujet`, `message`, `date_soumission`) VALUES
(1, 'Noé Labbé', 'noe.labbe@exemple.com', 'Intérêt pour l\'appartement situé à Euratech', 'Serait-il possible d\'avoir davantage d\'infos sur l\'appart ?', '2025-03-27 21:34:21'),
(2, 'Leo Roussel', 'leo.roussel@lacatholille.fr', 'test', 'test', '2025-03-27 21:42:42'),
(3, 'Leo Roussel', 'leo.roussel@lacatholille.fr', 'test', 'test', '2025-03-27 22:18:25');

-- --------------------------------------------------------

--
-- Table structure for table `doctrine_migration_versions`
--

CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) COLLATE utf8mb3_unicode_ci NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `doctrine_migration_versions`
--

INSERT INTO `doctrine_migration_versions` (`version`, `executed_at`, `execution_time`) VALUES
('DoctrineMigrations\\Version20250319204533', '2025-03-19 20:48:45', 69),
('DoctrineMigrations\\Version20250319205631', '2025-03-19 20:56:53', 74),
('DoctrineMigrations\\Version20250319210538', '2025-03-19 21:05:47', 59),
('DoctrineMigrations\\Version20250319222939', '2025-03-19 22:30:25', 15),
('DoctrineMigrations\\Version20250319234553', '2025-03-19 23:47:43', 36),
('DoctrineMigrations\\Version20250319235202', '2025-03-19 23:52:28', 33),
('DoctrineMigrations\\Version20250319235529', '2025-03-19 23:55:42', 33),
('DoctrineMigrations\\Version20250323002548', '2025-03-23 00:26:53', 23),
('DoctrineMigrations\\Version20250323002944', '2025-03-24 19:20:51', 0),
('DoctrineMigrations\\Version20250324164047', NULL, NULL),
('DoctrineMigrations\\Version20250324181155', NULL, NULL),
('DoctrineMigrations\\Version20250326134433', '2025-03-27 21:32:37', 56),
('DoctrineMigrations\\Version20250327214934', '2025-03-27 21:49:59', 230);

-- --------------------------------------------------------

--
-- Table structure for table `favori`
--

CREATE TABLE `favori` (
  `id` int NOT NULL,
  `utilisateur_id` int NOT NULL,
  `bien_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `favori`
--

INSERT INTO `favori` (`id`, `utilisateur_id`, `bien_id`) VALUES
(1, 2, 18),
(3, 2, 13),
(4, 1, 6),
(5, 1, 18),
(6, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `messenger_messages`
--

CREATE TABLE `messenger_messages` (
  `id` bigint NOT NULL,
  `body` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `headers` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue_name` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `available_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `delivered_at` datetime DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int NOT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `prenom`, `nom`, `password`, `email`, `role`) VALUES
(1, 'Noé', 'Labbé', '$2y$13$yfcsmLQ6kM8imLn08TYp3u5GsAz.sKMe8Ms8GV2tXxpSNlD1DF6.G', 'noe.labbe@lacatholille.fr', 1),
(2, 'Léo', 'Roussel--Cousin', '$2y$13$Z5.cHOTCxpFN5.r2QnJvZeaOpwAJ3mvLu2TEaFFqXZ49pvCSykwOe', 'leo.roussel@lacatholille.fr', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biens`
--
ALTER TABLE `biens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctrine_migration_versions`
--
ALTER TABLE `doctrine_migration_versions`
  ADD PRIMARY KEY (`version`);

--
-- Indexes for table `favori`
--
ALTER TABLE `favori`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_EF85A2CCFB88E14F` (`utilisateur_id`),
  ADD KEY `IDX_EF85A2CCBD95B80F` (`bien_id`);

--
-- Indexes for table `messenger_messages`
--
ALTER TABLE `messenger_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_75EA56E0FB7336F0` (`queue_name`),
  ADD KEY `IDX_75EA56E0E3BD61CE` (`available_at`),
  ADD KEY `IDX_75EA56E016BA31DB` (`delivered_at`);

--
-- Indexes for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biens`
--
ALTER TABLE `biens`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `favori`
--
ALTER TABLE `favori`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `messenger_messages`
--
ALTER TABLE `messenger_messages`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favori`
--
ALTER TABLE `favori`
  ADD CONSTRAINT `FK_EF85A2CCBD95B80F` FOREIGN KEY (`bien_id`) REFERENCES `biens` (`id`),
  ADD CONSTRAINT `FK_EF85A2CCFB88E14F` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateur` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
