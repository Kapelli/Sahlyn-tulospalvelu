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