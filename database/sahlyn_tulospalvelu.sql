-- MySQL 8.4 / phpMyAdmin
-- Uuden sahlyn_tulospalvelu-tietokannan asennus. Ei DROP- tai DELETE-komentoja.
-- Olemassa olevalle tietokannalle kayta paivitys_sahlyn_tulospalvelu.sql-tiedostoa.
-- Nimeaminen: pienet kirjaimet, ei ääkkösiä.
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS `sahlyn_tulospalvelu` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sahlyn_tulospalvelu`;

CREATE TABLE `kayttajat` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `sahkoposti` VARCHAR(254) NOT NULL UNIQUE,
  `rooli` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `salasana` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `kayttaja_id` INT NOT NULL,
  `token_hash` CHAR(64) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `used_at` DATETIME NULL DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_password_reset_token_hash` (`token_hash`),
  KEY `idx_password_reset_user` (`kayttaja_id`),
  FOREIGN KEY (`kayttaja_id`) REFERENCES `kayttajat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `pelaajat` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nimi` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

CREATE TABLE `tiimit` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nimi` VARCHAR(50) NOT NULL UNIQUE,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

CREATE TABLE `kaudet` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `kausi` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kaudet_kausi` (`kausi`)
) ENGINE=InnoDB;

CREATE TABLE `peli` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `kausi_id` INT NOT NULL,
  `paivamaara` DATE NOT NULL,
  `status` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_peli_paivamaara` (`paivamaara`),
  FOREIGN KEY (`kausi_id`) REFERENCES `kaudet` (`id`)
) ENGINE=InnoDB;

CREATE TABLE `peli_tiimi` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `peli_id` INT NOT NULL,
  `tiimit_id` INT NOT NULL,
  `pelaajat_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE (`peli_id`, `pelaajat_id`),
  FOREIGN KEY (`peli_id`) REFERENCES `peli` (`id`),
  FOREIGN KEY (`tiimit_id`) REFERENCES `tiimit` (`id`),
  FOREIGN KEY (`pelaajat_id`) REFERENCES `pelaajat` (`id`)
) ENGINE=InnoDB;

CREATE TABLE `erat` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `eran_numero` SMALLINT UNSIGNED NOT NULL,
  `peli_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE (`peli_id`, `eran_numero`),
  FOREIGN KEY (`peli_id`) REFERENCES `peli` (`id`)
) ENGINE=InnoDB;

CREATE TABLE `maalit` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `peli_tiimi_id` INT NOT NULL,
  `erat_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`peli_tiimi_id`) REFERENCES `peli_tiimi` (`id`),
  FOREIGN KEY (`erat_id`) REFERENCES `erat` (`id`)
) ENGINE=InnoDB;
-- Sovelluksen tulee tarkistaa, etta maalin pelaaja ja era kuuluvat samaan peliin.

-- PHP-validointi: rooli 0 tai 1, status 0, 1 tai 2, eran_numero > 0.

-- Peliasetukset
CREATE TABLE IF NOT EXISTS `peliasetukset` (
  `id` TINYINT UNSIGNED NOT NULL,
  `voittomaalit` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `pelipaivat_lista` VARCHAR(13) NOT NULL DEFAULT '2,4,5',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Oletustiedot: kiinteat tiimit ja peliasetukset.
INSERT INTO `tiimit` (`id`, `nimi`)
VALUES (1, 'Punaiset'), (2, 'Mustat');

INSERT INTO `peliasetukset` (`id`) VALUES (1)
ON DUPLICATE KEY UPDATE `id` = `id`;

-- Kayttajat: ensimmainen tili luodaan sovelluksen tai erillisen asennuksen kautta.
-- Pelaajat: lisataan asetuksissa.
-- Kausi: yksi kalenterivuosi; PHP luo tarvittaessa.
-- Peli: yksi peli paivassa; PHP luo ennen joukkueiden muodostamista (status 0).
-- Peli_tiimi: luodaan pelaajia valittaessa.
-- Erat: ensimmainen era luodaan pelia aloitettaessa (status 1), seuraavat pelitilassa.
-- Maalit: luodaan pelitilassa. Paattyneen pelin status on 2.
-- Ei testikayttajia, testipelaajia, kausia, peleja, eria tai maaleja.
