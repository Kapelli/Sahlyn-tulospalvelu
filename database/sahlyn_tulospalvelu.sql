-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Isäntä: 127.0.0.1:3306
-- Luontiaika: 03.12.2026 klo 08:39
-- Palvelimen versio: 8.4.7
-- PHP-versio 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Tietokanta: `sahlyn_tulospalvelu`
--

-- --------------------------------------------------------

--
-- Rakenne taululle `erat`
--

DROP TABLE IF EXISTS `erat`;
CREATE TABLE IF NOT EXISTS `erat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `eran_numero` smallint UNSIGNED NOT NULL,
  `peli_id` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `peli_id` (`peli_id`,`eran_numero`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Rakenne taululle `kaudet`
--

DROP TABLE IF EXISTS `kaudet`;
CREATE TABLE IF NOT EXISTS `kaudet` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kausi` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Vedos taulusta `kaudet`
--

INSERT INTO `kaudet` (`id`, `kausi`) VALUES
(1, 1);

-- --------------------------------------------------------

--
-- Rakenne taululle `kayttajat`
--

DROP TABLE IF EXISTS `kayttajat`;
CREATE TABLE IF NOT EXISTS `kayttajat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sahkoposti` varchar(254) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rooli` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `salasana` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sahkoposti` (`sahkoposti`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Rakenne taululle `maalit`
--

DROP TABLE IF EXISTS `maalit`;
CREATE TABLE IF NOT EXISTS `maalit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `peli_tiimi_id` int NOT NULL,
  `erat_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `peli_tiimi_id` (`peli_tiimi_id`),
  KEY `erat_id` (`erat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Rakenne taululle `pelaajat`
--

DROP TABLE IF EXISTS `pelaajat`;
CREATE TABLE IF NOT EXISTS `pelaajat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nimi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Vedos taulusta `pelaajat`
--

INSERT INTO `pelaajat` (`id`, `nimi`) VALUES
(1, 'Vilho'),
(2, 'lätti'),
(3, 'jarkko'),
(4, 'toni'),
(5, 'kaapo'),
(6, 'henkka'),
(7, 'lenni'),
(8, 'jonne'),
(9, 'leevi'),
(10, 'viljo');

-- --------------------------------------------------------

--
-- Rakenne taululle `peli`
--

DROP TABLE IF EXISTS `peli`;
CREATE TABLE IF NOT EXISTS `peli` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kausi_id` int NOT NULL,
  `paivamaara` date NOT NULL,
  `status` tinyint UNSIGNED NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `kausi_id` (`kausi_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Vedos taulusta `peli`
--

INSERT INTO `peli` (`id`, `kausi_id`, `paivamaara`, `status`) VALUES
(1, 1, '0000-00-00', 0);

-- --------------------------------------------------------

--
-- Rakenne taululle `peliasetukset`
--

DROP TABLE IF EXISTS `peliasetukset`;
CREATE TABLE IF NOT EXISTS `peliasetukset` (
  `id` tinyint UNSIGNED NOT NULL,
  `voittomaalit` tinyint UNSIGNED NOT NULL DEFAULT '5',
  `pelipaivat_lista` varchar(13) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '2,4,5',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Vedos taulusta `peliasetukset`
--

INSERT INTO `peliasetukset` (`id`, `voittomaalit`, `pelipaivat_lista`) VALUES
(1, 5, '2,4,5');

-- --------------------------------------------------------

--
-- Rakenne taululle `peli_tiimi`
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Vedos taulusta `peli_tiimi`
--

INSERT INTO `peli_tiimi` (`id`, `peli_id`, `tiimit_id`, `pelaajat_id`) VALUES
(1, 1, 1, 1),
(2, 1, 1, 2),
(3, 1, 2, 3);

-- --------------------------------------------------------

--
-- Rakenne taululle `tiimit`
--

DROP TABLE IF EXISTS `tiimit`;
CREATE TABLE IF NOT EXISTS `tiimit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nimi` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nimi` (`nimi`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Vedos taulusta `tiimit`
--

INSERT INTO `tiimit` (`id`, `nimi`) VALUES
(2, 'Mustat'),
(1, 'Punaiset');

--
-- Rajoitteet vedostauluille
--

--
-- Rajoitteet taululle `erat`
--
ALTER TABLE `erat`
  ADD CONSTRAINT `erat_ibfk_1` FOREIGN KEY (`peli_id`) REFERENCES `peli` (`id`);

--
-- Rajoitteet taululle `maalit`
--
ALTER TABLE `maalit`
  ADD CONSTRAINT `maalit_ibfk_1` FOREIGN KEY (`peli_tiimi_id`) REFERENCES `peli_tiimi` (`id`),
  ADD CONSTRAINT `maalit_ibfk_2` FOREIGN KEY (`erat_id`) REFERENCES `erat` (`id`);

--
-- Rajoitteet taululle `peli`
--
ALTER TABLE `peli`
  ADD CONSTRAINT `peli_ibfk_1` FOREIGN KEY (`kausi_id`) REFERENCES `kaudet` (`id`);

--
-- Rajoitteet taululle `peli_tiimi`
--
ALTER TABLE `peli_tiimi`
  ADD CONSTRAINT `peli_tiimi_ibfk_1` FOREIGN KEY (`peli_id`) REFERENCES `peli` (`id`),
  ADD CONSTRAINT `peli_tiimi_ibfk_2` FOREIGN KEY (`tiimit_id`) REFERENCES `tiimit` (`id`),
  ADD CONSTRAINT `peli_tiimi_ibfk_3` FOREIGN KEY (`pelaajat_id`) REFERENCES `pelaajat` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
