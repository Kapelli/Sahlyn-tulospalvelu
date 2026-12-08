-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 08, 2026 at 10:13 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sahlyn_tulospalvelu`
--

-- --------------------------------------------------------

--
-- Table structure for table `erat`
--

DROP TABLE IF EXISTS `erat`;
CREATE TABLE IF NOT EXISTS `erat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `eran_numero` smallint UNSIGNED NOT NULL,
  `peli_id` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `peli_id` (`peli_id`,`eran_numero`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `erat`
--

INSERT INTO `erat` (`id`, `eran_numero`, `peli_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 2, 2),
(4, 3, 2);

-- --------------------------------------------------------

--
-- Table structure for table `kaudet`
--

DROP TABLE IF EXISTS `kaudet`;
CREATE TABLE IF NOT EXISTS `kaudet` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kausi` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kaudet_kausi` (`kausi`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kaudet`
--

INSERT INTO `kaudet` (`id`, `kausi`) VALUES
(1, 2026),
(2, 2027);

-- --------------------------------------------------------

--
-- Table structure for table `kayttajat`
--

DROP TABLE IF EXISTS `kayttajat`;
CREATE TABLE IF NOT EXISTS `kayttajat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sahkoposti` varchar(254) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rooli` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `salasana` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sahkoposti` (`sahkoposti`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kayttajat`
--

INSERT INTO `kayttajat` (`id`, `sahkoposti`, `rooli`, `salasana`) VALUES
(1, '', 1, '$2y$10$R1fQS4YzVzU6Utckh4l4NeERC8z1OUHguzRvCWeYLrEGmxBi9HdZO');

-- --------------------------------------------------------

--
-- Table structure for table `maalit`
--

DROP TABLE IF EXISTS `maalit`;
CREATE TABLE IF NOT EXISTS `maalit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `peli_tiimi_id` int NOT NULL,
  `erat_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `peli_tiimi_id` (`peli_tiimi_id`),
  KEY `erat_id` (`erat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `maalit`
--

INSERT INTO `maalit` (`id`, `peli_tiimi_id`, `erat_id`) VALUES
(1, 1, 1),
(2, 3, 2),
(3, 3, 2),
(4, 4, 2),
(5, 4, 2),
(6, 3, 2),
(7, 3, 2),
(8, 4, 2),
(9, 3, 2),
(10, 3, 3),
(11, 3, 3),
(12, 3, 3),
(13, 3, 3),
(14, 4, 3),
(15, 4, 3),
(16, 4, 3),
(17, 4, 3),
(18, 4, 3),
(19, 3, 4),
(20, 3, 4),
(21, 3, 4),
(22, 4, 4),
(23, 4, 4),
(24, 4, 4),
(25, 3, 4),
(26, 3, 4);

-- --------------------------------------------------------

--
-- Table structure for table `pelaajat`
--

DROP TABLE IF EXISTS `pelaajat`;
CREATE TABLE IF NOT EXISTS `pelaajat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nimi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelaajat`
--

INSERT INTO `pelaajat` (`id`, `nimi`) VALUES
(1, 'Pasi'),
(2, 'pekka');

-- --------------------------------------------------------

--
-- Table structure for table `peli`
--

DROP TABLE IF EXISTS `peli`;
CREATE TABLE IF NOT EXISTS `peli` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kausi_id` int NOT NULL,
  `paivamaara` date NOT NULL,
  `status` tinyint UNSIGNED NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_peli_paivamaara` (`paivamaara`),
  KEY `kausi_id` (`kausi_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peli`
--

INSERT INTO `peli` (`id`, `kausi_id`, `paivamaara`, `status`) VALUES
(1, 1, '2026-12-07', 3),
(2, 1, '2026-12-08', 3);

-- --------------------------------------------------------

--
-- Table structure for table `peliasetukset`
--

DROP TABLE IF EXISTS `peliasetukset`;
CREATE TABLE IF NOT EXISTS `peliasetukset` (
  `id` tinyint UNSIGNED NOT NULL,
  `voittomaalit` tinyint UNSIGNED NOT NULL DEFAULT '5',
  `pelipaivat_lista` varchar(13) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '2,4,5',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peliasetukset`
--

INSERT INTO `peliasetukset` (`id`, `voittomaalit`, `pelipaivat_lista`) VALUES
(1, 5, '2,4,5');

-- --------------------------------------------------------

--
-- Table structure for table `peli_tiimi`
--

DROP TABLE IF EXISTS `peli_tiimi`;
CREATE TABLE IF NOT EXISTS `peli_tiimi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `peli_id` int NOT NULL,
  `tiimit_id` int NOT NULL,
  `pelaajat_id` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `peli_id` (`peli_id`,`pelaajat_id`),
  KEY `tiimit_id` (`tiimit_id`),
  KEY `pelaajat_id` (`pelaajat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peli_tiimi`
--

INSERT INTO `peli_tiimi` (`id`, `peli_id`, `tiimit_id`, `pelaajat_id`) VALUES
(1, 1, 1, 1),
(2, 1, 2, 2),
(3, 2, 1, 1),
(4, 2, 2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tiimit`
--

DROP TABLE IF EXISTS `tiimit`;
CREATE TABLE IF NOT EXISTS `tiimit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nimi` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nimi` (`nimi`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tiimit`
--

INSERT INTO `tiimit` (`id`, `nimi`) VALUES
(2, 'Mustat'),
(1, 'Punaiset');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `erat`
--
ALTER TABLE `erat`
  ADD CONSTRAINT `erat_ibfk_1` FOREIGN KEY (`peli_id`) REFERENCES `peli` (`id`);

--
-- Constraints for table `maalit`
--
ALTER TABLE `maalit`
  ADD CONSTRAINT `maalit_ibfk_1` FOREIGN KEY (`peli_tiimi_id`) REFERENCES `peli_tiimi` (`id`),
  ADD CONSTRAINT `maalit_ibfk_2` FOREIGN KEY (`erat_id`) REFERENCES `erat` (`id`);

--
-- Constraints for table `peli`
--
ALTER TABLE `peli`
  ADD CONSTRAINT `peli_ibfk_1` FOREIGN KEY (`kausi_id`) REFERENCES `kaudet` (`id`);

--
-- Constraints for table `peli_tiimi`
--
ALTER TABLE `peli_tiimi`
  ADD CONSTRAINT `peli_tiimi_ibfk_1` FOREIGN KEY (`peli_id`) REFERENCES `peli` (`id`),
  ADD CONSTRAINT `peli_tiimi_ibfk_2` FOREIGN KEY (`tiimit_id`) REFERENCES `tiimit` (`id`),
  ADD CONSTRAINT `peli_tiimi_ibfk_3` FOREIGN KEY (`pelaajat_id`) REFERENCES `pelaajat` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
