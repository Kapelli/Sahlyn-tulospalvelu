-- MySQL 8.4 / phpMyAdmin
-- Luo rakenne erilliseen sahlyn_tulospalvelu_v3-tietokantaan. Ei poista vanhoja tietoja.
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

CREATE TABLE `peli` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `kausi_id` INT NOT NULL,
  `paivamaara` DATE NOT NULL,
  `status` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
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

CREATE TABLE pelipaivat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Kausi VARCHAR(20) NOT NULL,
    Paivamaara DATE NOT NULL,
    PunainenMaalit TINYINT UNSIGNED NOT NULL,
    MustaMaalit TINYINT UNSIGNED NOT NULL,
    INDEX (Kausi)
) CHARACTER SET utf8mb4;

INSERT INTO pelipaivat (Kausi, Paivamaara, PunainenMaalit, MustaMaalit) VALUES
('2026', '2026-11-17', 3, 2),
('2026', '2026-11-12', 1, 3),
('2026', '2026-11-10', 4, 2),
('2026', '2026-11-05', 2, 3);


CREATE TABLE pelaajatilastot (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Kausi VARCHAR(20) NOT NULL,
    Pelaaja VARCHAR(50) NOT NULL,
    Maalit SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    INDEX (Kausi)
) CHARACTER SET utf8mb4;

INSERT INTO pelaajatilastot (Kausi, Pelaaja, Maalit) VALUES
('2026', 'Matti', 48),
('2026', 'Pekka', 43),
('2026', 'Jarkko', 37),
('2026', 'Antti', 32),
('2026', 'Ville', 26);
-- Sovelluksen tulee tarkistaa, etta maalin pelaaja ja era kuuluvat samaan peliin.

-- PHP-validointi: rooli 0 tai 1, status 0, 1 tai 2, eran_numero > 0.
