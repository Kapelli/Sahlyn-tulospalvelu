-- Aja kerran olemassa olevassa tietokannassa ennen PHP-tiedostojen päivittämistä.
ALTER TABLE `pelaajat`
  ADD COLUMN `anonymisoitu` TINYINT UNSIGNED NOT NULL DEFAULT 0;
