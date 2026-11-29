USE sahlyn_tulospalvelu;

CREATE TABLE IF NOT EXISTS peliasetukset (
    id TINYINT UNSIGNED PRIMARY KEY,
    voittomaalit TINYINT UNSIGNED NOT NULL DEFAULT 5,
    pelipaivat TINYINT UNSIGNED NOT NULL DEFAULT 26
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

UPDATE peliasetukset
SET pelipaivat_lista = CONCAT_WS(',',
    IF(pelipaivat & 1, '1', NULL),
    IF(pelipaivat & 2, '2', NULL),
    IF(pelipaivat & 4, '3', NULL),
    IF(pelipaivat & 8, '4', NULL),
    IF(pelipaivat & 16, '5', NULL),
    IF(pelipaivat & 32, '6', NULL),
    IF(pelipaivat & 64, '7', NULL)
)
WHERE pelipaivat_lista IS NULL;
