USE sahlyn_tulospalvelu;

CREATE TABLE IF NOT EXISTS peliasetukset (
    id TINYINT UNSIGNED PRIMARY KEY,
    voittomaalit TINYINT UNSIGNED NOT NULL DEFAULT 5,
    pelipaivat_lista VARCHAR(13) NOT NULL DEFAULT '2,4,5'
) ENGINE=InnoDB;

INSERT IGNORE INTO peliasetukset (id) VALUES (1);


-- Säilytä vanha arvo ja siirrä viikonpäivät luettavaan muotoon kerran.
SET @pelipaivat_muutos = IF(
    EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'peliasetukset'
          AND COLUMN_NAME = 'pelipaivat_lista'
    ),
    'SELECT 1',
    'ALTER TABLE peliasetukset ADD COLUMN pelipaivat_lista VARCHAR(13) NULL'
);
PREPARE pelipaivat_muutos FROM @pelipaivat_muutos;
EXECUTE pelipaivat_muutos;
DEALLOCATE PREPARE pelipaivat_muutos;

