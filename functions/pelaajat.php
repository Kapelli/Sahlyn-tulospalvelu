
<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

const MIN_PLAYERS_PER_TEAM = 1;

$settingsDb = require __DIR__ . '/../database/db.php';

// Hae kaikki pelaajat
function getAllPlayers(mysqli $db): array
{
    return $db->query(
        'SELECT id, nimi FROM pelaajat WHERE anonymisoitu = 0 ORDER BY nimi'
    )->fetch_all(MYSQLI_ASSOC);
}

// Hae kaikki tiimit
function getAllTeams(mysqli $db): array
{
    return $db->query(
        'SELECT id, nimi FROM tiimit ORDER BY id'
    )->fetch_all(MYSQLI_ASSOC);
}

// Hae tai luo nykyinen kausi
function getOrCreateSeason(mysqli $db): int
{
    $db->query(
        'INSERT INTO kaudet (kausi)
         VALUES (YEAR(CURDATE()))
         ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)'
    );

    return (int) $db->insert_id;
}

// Hae päivän peli
function getCurrentGame(mysqli $db): ?array
{
    return $db->query(
        'SELECT id, kausi_id, paivamaara, status
         FROM peli
         WHERE paivamaara = CURDATE()
         ORDER BY id DESC
         LIMIT 1'
    )->fetch_assoc();
}

// Hae tai luo päivän peli
function getOrCreateGame(mysqli $db): array
{
    $peli = getCurrentGame($db);

    if ($peli) {
        return $peli;
    }

    $kausiId = getOrCreateSeason($db);

    $stmt = $db->prepare(
        'INSERT INTO peli (kausi_id, paivamaara, status)
         VALUES (?, CURDATE(), 0)
         ON DUPLICATE KEY UPDATE id = id'
    );

    $stmt->bind_param('i', $kausiId);
    $stmt->execute();

    return getCurrentGame($db)
        ?? throw new DomainException('Peliä ei löytynyt.');
}

// Lukitse päivän peli POST-transaktion ajaksi.
function getGameForUpdate(mysqli $db): array
{
    $peli = $db->query(
        'SELECT id, status FROM peli
         WHERE paivamaara = CURDATE()
         LIMIT 1
         FOR UPDATE'
    )->fetch_assoc();

    if (!$peli) {
        throw new DomainException('Peliä ei löytynyt.');
    }

    return $peli;
}

function canEditLineup(array $peli): bool
{
    return in_array((int) $peli['status'], [0, 1], true);
}

function getEditableGame(mysqli $db): array
{
    $peli = getGameForUpdate($db);
    if (!canEditLineup($peli)) {
        throw new DomainException('Kokoonpanoa ei voi enää muokata.');
    }

    return $peli;
}

// Hae tiimin pelaajat
function getPlayersByTeam(
    mysqli $db,
    int $teamId,
    int $peliId
): array
{
    $stmt = $db->prepare(
        'SELECT p.id, p.nimi
         FROM pelaajat p
         INNER JOIN peli_tiimi pt
             ON p.id = pt.pelaajat_id
         WHERE pt.tiimit_id = ?
         AND pt.peli_id = ?
         AND pt.kokoonpanossa = 1
         ORDER BY p.id'
    );

    $stmt->bind_param('ii', $teamId, $peliId);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Hae pelaajat, joita ei ole vielä lisätty peliin
function getAvailablePlayers(mysqli $db, int $peliId): array
{
    $stmt = $db->prepare(
        'SELECT p.id, p.nimi
         FROM pelaajat p
         WHERE p.anonymisoitu = 0 AND NOT EXISTS (
             SELECT 1
             FROM peli_tiimi pt
             WHERE pt.pelaajat_id = p.id
             AND pt.peli_id = ?
             AND pt.kokoonpanossa = 1
         )
         ORDER BY p.nimi'
    );

    $stmt->bind_param('i', $peliId);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Lisää pelaaja tiimiin
function addPlayerToTeam(mysqli $db, array $input): void
{
    $peliId = (int) getEditableGame($db)['id'];

    $playerId = (int) ($input['player_id'] ?? 0);
    $teamId = (int) ($input['team_id'] ?? 0);

    if ($playerId <= 0 || $teamId <= 0) {
        throw new DomainException(
            'Tarvittavat tiedot puuttuvat.'
        );
    }

    $stmt = $db->prepare(
        'INSERT INTO peli_tiimi
         (peli_id, tiimit_id, pelaajat_id)
         SELECT ?, ?, id FROM pelaajat WHERE id = ? AND anonymisoitu = 0
         ON DUPLICATE KEY UPDATE kokoonpanossa = 1'
    );

    $stmt->bind_param('iii', $peliId, $teamId, $playerId);

    try {
        $stmt->execute();
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() !== 1062) {
            throw $e;
        }
    }
}

// Poista pelaaja kokoonpanosta ja säilytä maaleihin liittyvä joukkuejäsenyys.
function removePlayerFromTeam(mysqli $db, array $input): void
{
    $peli = getEditableGame($db);
    $peliId = (int) $peli['id'];

    $playerId = (int) ($input['player_id'] ?? 0);
    $teamId = (int) ($input['team_id'] ?? 0);

    if ($playerId <= 0 || $teamId <= 0) {
        throw new DomainException(
            'Tarvittavat tiedot puuttuvat.'
        );
    }

    if ((int) $peli['status'] === 1
        && count(getPlayersByTeam($db, $teamId, $peliId)) <= MIN_PLAYERS_PER_TEAM) {
        throw new DomainException('Joukkueessa pitää olla vähintään yksi pelaaja myös poiston jälkeen.');
    }

    $stmt = $db->prepare(
        'UPDATE peli_tiimi
         SET kokoonpanossa = 0
         WHERE peli_id = ?
         AND tiimit_id = ?
         AND pelaajat_id = ?'
    );

    $stmt->bind_param('iii', $peliId, $teamId, $playerId);
    $stmt->execute();
}

// Aloita peli ja luo ensimmäinen erä
function startGame(mysqli $db): void
{
    $peli = getGameForUpdate($db);
    if ((int) $peli['status'] !== 0) {
        throw new DomainException('Peli on jo aloitettu tai päättynyt.');
    }

    $peliId = (int) $peli['id'];

    $teams = getAllTeams($db);

    if (count($teams) !== 2) {
        throw new DomainException(
            'Pelissä pitää olla kaksi joukkuetta.'
        );
    }

    // Tarkista molempien joukkueiden pelaajat
    foreach ($teams as $team) {
        $players = getPlayersByTeam(
            $db,
            (int) $team['id'],
            $peliId
        );

        if (count($players) < MIN_PLAYERS_PER_TEAM) {
            throw new DomainException(
                'Molemmissa joukkueissa pitää olla vähintään yksi pelaaja.'
            );
        }
    }

    // Muuta pelin tila
    $stmt = $db->prepare(
        'UPDATE peli
         SET status = 1
         WHERE id = ?
         AND status = 0'
    );

    $stmt->bind_param('i', $peliId);
    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        throw new DomainException(
            'Peliä ei voitu aloittaa.'
        );
    }

  
 // Luo ensimmäinen erä, jos sitä ei vielä ole
    $stmt = $db->prepare(
    'INSERT INTO erat (eran_numero, peli_id)
     SELECT 1, ?
     WHERE NOT EXISTS (
         SELECT 1 FROM erat
         WHERE peli_id = ? AND eran_numero = 1
     )'
);

        $stmt->bind_param('ii', $peliId, $peliId);
        $stmt->execute();
        $stmt->close();
}

// Käsittele POST-pyyntö
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfIsValid('pelaajat', $_POST['token'] ?? null)) {
        http_response_code(403);
        exit('Toiminto ei ole sallittu.');
    }

    $action = $_POST['action'] ?? '';
    $redirect = ($assetBasePath ?? '../') . 'index.php?page=pelaajat';

    $settingsDb->begin_transaction();

    try {
    //   jos action on add-player-to-team, remove-player-from-team tai start-game, suoritetaan vastaava funktio
        if ($action === 'add-player-to-team') {

            addPlayerToTeam($settingsDb, $_POST);

        } elseif ($action === 'remove-player-from-team') {

            removePlayerFromTeam($settingsDb, $_POST);

        } elseif ($action === 'start-game') {

            startGame($settingsDb);
            $redirect = ($assetBasePath ?? '../') . 'index.php?page=pelitila';

        } else {

            throw new DomainException(
                'Tuntematon toiminto.'
            );
        }

        $settingsDb->commit();

        header('Location: ' . $redirect);
        exit;
//    jos poikkeus tapahtuu, perutaan transaktio ja asetetaan virheviesti
    } catch (DomainException $e) {

        $settingsDb->rollback();
        $error = $e->getMessage();

    } catch (Throwable $e) {

        $settingsDb->rollback();
        throw $e;
    }
}

// Hae tai luo päivän peli
$peli = getOrCreateGame($settingsDb);

$peliId = (int) $peli['id'];
$peliStatus = (int) $peli['status'];

// Hae valittavissa olevat pelaajat
$canEditLineup = canEditLineup($peli);
$allPlayers = $canEditLineup
    ? getAvailablePlayers($settingsDb, $peliId)
    : [];

// Hae tiimit
$tiimi = getAllTeams($settingsDb);
