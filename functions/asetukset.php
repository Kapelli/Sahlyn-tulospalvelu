<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$settingsDb = require __DIR__ . '/../database/db.php';

// Asetusten käsittelyyn liittyvät funktiot
function settingsInteger(mixed $value, int $min, int $max): int
{
    $result = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
    if ($result === false) {
        throw new DomainException('Virheellinen valinta.');
    }
    return $result;
}

// Tallentaa asetukset tietokantaan. Heittää poikkeuksen, jos syöte on virheellinen.
function saveSettings(mysqli $db, array $input): void
{
    $action = $input['action'] ?? '';
    if ($action === 'rules') {
        $goals = settingsInteger($input['goals'] ?? null, 1, 10);
        $db->execute_query('UPDATE peliasetukset SET voittomaalit = ? WHERE id = 1', [$goals]);
    } elseif ($action === 'weekdays') {
        $days = $input['days'] ?? [];
        if (!is_array($days)) {
            throw new DomainException('Virheelliset pelipäivät.');
        }

        $selectedDays = [];
        foreach ($days as $day) {
            $selectedDays[] = settingsInteger($day, 1, 7);
        }
        $selectedDays = array_unique($selectedDays);
        sort($selectedDays);
        $db->execute_query('UPDATE peliasetukset SET pelipaivat_lista = ? WHERE id = 1', [implode(',', $selectedDays)]);
         } elseif ($action === 'add-player') {
        // Lisätään uusi pelaaja tietokantaan. Heittää poikkeuksen, jos syöte on virheellinen.
        $name = $input['name'] ?? '';
        $name = is_string($name) ? trim($name) : '';
        if ($name === '' || mb_strlen($name) > 100) {
            throw new DomainException('Anna pelaajan nimi (1–100 merkkiä).');
        }
        $db->execute_query('INSERT INTO pelaajat (nimi) VALUES (?)', [$name]);
    } elseif ($action === 'remove-player' || $action === 'anonymize-player') {
        $id = settingsInteger($input['id'] ?? null, 1, PHP_INT_MAX);
        $db->begin_transaction();
        try {
            $games = $db->execute_query(
                'SELECT p.status, pt.kokoonpanossa, p.paivamaara = CURDATE() AS tanaan
                 FROM peli p
                 JOIN peli_tiimi pt ON pt.peli_id = p.id
                 WHERE pt.pelaajat_id = ? AND (pt.kokoonpanossa = 1 OR p.paivamaara = CURDATE())
                 FOR UPDATE',
                [$id]
            );
            while ($game = $games->fetch_assoc()) {
                if ($action === 'anonymize-player' && (bool) $game['tanaan']) {
                    throw new DomainException('Tämän päivän peliin osallistuneen pelaajan nimen voi piilottaa aikaisintaan huomenna.');
                }
                if ((int) $game['status'] === 1 && (bool) $game['kokoonpanossa']) {
                    throw new DomainException('Pelaaja on mukana käynnissä olevassa pelissä. Muokkaa kokoonpanoa Pelaajat-sivulla.');
                }
            }

            if ($action === 'anonymize-player') {
                $db->execute_query(
                    'UPDATE pelaajat SET anonymisoitu = 1 WHERE id = ?',
                    [$id]
                );
                $db->execute_query('UPDATE peli_tiimi SET kokoonpanossa = 0 WHERE pelaajat_id = ?', [$id]);
            } else {
                $db->execute_query('DELETE FROM peli_tiimi WHERE pelaajat_id = ?', [$id]);
                $db->execute_query('DELETE FROM pelaajat WHERE id = ?', [$id]);
            }
            $db->commit();
        } catch (Throwable $error) {
            $db->rollback();
            throw $error;
        }
    } elseif ($action === 'restore-player-name') {
        $id = settingsInteger($input['id'] ?? null, 1, PHP_INT_MAX);
        $db->execute_query(
            "UPDATE pelaajat SET anonymisoitu = 0
             WHERE id = ? AND anonymisoitu = 1 AND nimi <> 'Anonyymi pelaaja'",
            [$id]
        );
        if ($db->affected_rows !== 1) {
            throw new DomainException('Pelaajan nimeä ei voitu palauttaa.');
        }
    } elseif ($action === 'edit-user') {
        // Muokataan käyttäjätilin roolia ja salasanaa. Heittää poikkeuksen, jos syöte on virheellinen.
        $id = settingsInteger($input['id'] ?? null, 1, PHP_INT_MAX);
        $role = array_key_exists('role', $input) ? settingsInteger($input['role'], 0, 1) : null;
        $password = $input['password'] ?? '';
        if (!is_string($password) || $password !== ($input['confirmation'] ?? '')) {
            throw new DomainException('Salasanat eivät täsmää.');
        }
        if ($password !== '' && preg_match('/[\p{Z}\s]/u', $password) !== 0) {
            throw new DomainException('Salasana ei saa sisältää välilyöntejä tai muita tyhjemerkkejä.');
        }
        if ($password !== '' && mb_strlen($password, 'UTF-8') < 8) {
            throw new DomainException('Salasanassa on oltava vähintään 8 merkkiä.');
        }
        if (mb_strlen($password, 'UTF-8') > 32) {
            throw new DomainException('Salasanassa saa olla enintään 32 merkkiä.');
        }
        if (strlen($password) > 72 || str_contains($password, "\0")) {
            throw new DomainException('Salasanan enimmäispituus on 72 tavua, eikä se saa sisältää nollamerkkiä.');
        }
        $hash = $password === '' ? null : password_hash($password, PASSWORD_DEFAULT);

        if ($role === null) {
            if ($hash === null) {
                throw new DomainException('Anna uusi salasana.');
            }
            $db->execute_query('UPDATE kayttajat SET salasana = ? WHERE id = ?', [$hash, $id]);
            return;
        }

        $db->begin_transaction();
        try {
            if ($role === 1) {
                // Tarkistus ja tallennus käyttävät samoja lukkoja, jotta yksi ylläpitäjä jää aina jäljelle.
                $admins = $db->query(
                    'SELECT id FROM kayttajat WHERE rooli = 0 ORDER BY id FOR UPDATE'
                )->fetch_all(MYSQLI_ASSOC);
                if (count($admins) === 1 && (int) $admins[0]['id'] === $id) {
                    throw new DomainException('Viimeisen ylläpitäjän roolia ei voi muuttaa.');
                }
            }

            if ($hash === null) {
                $db->execute_query(
                    'UPDATE kayttajat SET rooli = ? WHERE id = ? AND rooli <> ?',
                    [$role, $id, $role]
                );
                if ($db->affected_rows === 0) {
                    throw new DomainException('Valitse uusi rooli tai anna uusi salasana.');
                }
            } else {
                $db->execute_query('UPDATE kayttajat SET rooli = ?, salasana = ? WHERE id = ?', [$role, $hash, $id]);
            }
            $db->commit();
        } catch (Throwable $error) {
            $db->rollback();
            throw $error;
        }
    } else {
        throw new DomainException('Tuntematon toiminto.');
    }
}


$_SESSION['asetukset_token'] ??= bin2hex(random_bytes(32));
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $token = $_POST['token'] ?? null;
    if (!is_string($token) || !hash_equals($_SESSION['asetukset_token'], $token)) {
        http_response_code(403);
        exit('Toiminto ei ole sallittu.');
    }
    unset($_SESSION['asetukset_notice_success']);
    try {
        saveSettings($settingsDb, $_POST);
        $_SESSION['asetukset_notice'] = ($_POST['action'] ?? '') === 'restore-player-name'
            ? 'Pelaajan nimi palautettiin.'
            : 'Muutokset tallennettu.';
        $_SESSION['asetukset_notice_success'] = true;
    } catch (DomainException $error) {
        $_SESSION['asetukset_notice'] = $error->getMessage();
    } catch (mysqli_sql_exception $error) {
        $_SESSION['asetukset_notice'] = $error->getCode() === 1451
            ? 'Pelaajalla on tallennettuja maaleja. Valitse Piilota nimi.'
            : 'Muutoksia ei voitu tallentaa.';
    }
    header('Location: ' . ($assetBasePath ?? '../') . 'index.php?page=asetukset', true, 303);
    exit;
}

// haetaan asetukset tietokannasta, jotta voidaan näyttää ne lomakkeessa
$settingsNotice = $_SESSION['asetukset_notice'] ?? '';
$settingsNoticeSuccess = $_SESSION['asetukset_notice_success'] ?? false;
unset($_SESSION['asetukset_notice'], $_SESSION['asetukset_notice_success']);
try {
    $gameSettings = $settingsDb->query('SELECT voittomaalit, pelipaivat_lista FROM peliasetukset WHERE id = 1')->fetch_assoc();
} catch (mysqli_sql_exception $error) {
    $gameSettings = null;
}
$settingsReady = $gameSettings !== null;

// hae pelaajat, jotta voidaan muokata ja poistaa
$settingsPlayers = $settingsDb->query(
    'SELECT p.id, p.nimi, p.anonymisoitu, EXISTS (
        SELECT 1 FROM peli_tiimi pt
        JOIN maalit m ON m.peli_tiimi_id = pt.id
        WHERE pt.pelaajat_id = p.id
    ) AS on_maaleja, EXISTS (
        SELECT 1 FROM peli_tiimi pt
        JOIN peli pe ON pe.id = pt.peli_id
        WHERE pt.pelaajat_id = p.id AND pe.paivamaara = CURDATE()
    ) AS pelissa_tanaan
    FROM pelaajat p
    ORDER BY p.nimi, p.id'
)->fetch_all(MYSQLI_ASSOC);

// hae käyttäjätilit, jotta voidaan muokata roolia ja salasanaa
$settingsAccounts = $settingsDb->query('SELECT id, rooli FROM kayttajat ORDER BY id')->fetch_all(MYSQLI_ASSOC);
