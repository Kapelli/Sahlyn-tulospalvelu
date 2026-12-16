<?php
// Sivun otsikko ja tietokantayhteys.
$pageTitle = 'Pelitila';
require_once __DIR__ . "/../Evaste/session.php";

if (($_SESSION["rooli"] ?? "") !== "admin") {
    http_response_code(403);
    exit("Pääsy estetty.");
}
$mysqli = require __DIR__ . '/../database/db.php';
$stylesBasePath = htmlspecialchars($assetBasePath ?? '../', ENT_QUOTES, 'UTF-8');

// Haetaan URL-osoitteesta pelin ID.
if (isset($_GET['id'])) {
    $peliId = filter_var($_GET['id'], FILTER_VALIDATE_INT);

    if ($peliId === false || $peliId < 1) {
        http_response_code(400);
        exit('Virheellinen pelin ID.');
    }

    $sql = "SELECT id, status FROM peli WHERE id = $peliId";
    $result = mysqli_query($mysqli, $sql);
    $peli = mysqli_fetch_assoc($result);
} else {
    // Jos ID:tä ei anneta, haetaan uusin peli.
    $sql = "SELECT id, status FROM peli ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($mysqli, $sql);
    $peli = mysqli_fetch_assoc($result);
}

// Tarkistetaan, löytyikö peli.
if (!$peli) {
    $tiettyPeliPuuttuu = isset($_GET['id']);
    if ($tiettyPeliPuuttuu) {
        http_response_code(404);
    }

    $navbarBasePath = $stylesBasePath;
    ?>
    <!doctype html>
    <html lang="fi">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Pelitila</title>
        <link rel="stylesheet" href="<?= $stylesBasePath ?>css/header.css">
        <link rel="stylesheet" href="<?= $stylesBasePath ?>css/page-layout.css">
        <link rel="stylesheet"
            href="<?= $stylesBasePath ?>css/pelitila.css?v=<?= filemtime(__DIR__ . '/../css/pelitila.css') ?>">
    </head>

    <body>
        <div class="app-shell">
            <?php include __DIR__ . '/../components/navbar.php'; ?>
            <?php include __DIR__ . '/../components/header.php'; ?>
            <main class="pelitila-tyhja">
                <h2><?= $tiettyPeliPuuttuu ? 'Peliä ei löytynyt' : 'Peliä ei ole vielä aloitettu' ?></h2>
                <a class="seuraavaEraNappi" href="<?= $stylesBasePath ?>index.php?page=pelaajat">Siirry Pelaajat-sivulle</a>
            </main>
        </div>
    </body>

    </html>
    <?php
    return;
}

$peliId = (int) $peli['id'];
$peliStatus = (int) $peli['status'];
$peliPaattynyt = $peliStatus === 2;
$peliKaynnissa = $peliStatus === 1;
$peliVainKatselu = !$peliKaynnissa;
$peliTilaviesti = $peliPaattynyt
    ? 'Peli on päättynyt. Tulokset ovat katseltavissa.'
    : ($peliStatus === 0
        ? 'Peliä ei ole aloitettu. Aloita peli Pelaajat sivulta.'
        : 'Peli ei ole käynnissä. Aloita peli Pelaajat sivulta.');

// Muodostetaan sivujen osoitteet.
$frontController = basename($_SERVER['SCRIPT_NAME']) === 'index.php';

if ($frontController) {
    $pelitilaUrl = $_SERVER['SCRIPT_NAME'] . '?page=pelitila&id=' . $peliId;
    $tilastotUrl = $_SERVER['SCRIPT_NAME'] . '?page=tilastot&id=' . $peliId;
    $pelaajatUrl = $_SERVER['SCRIPT_NAME'] . '?page=pelaajat';
} else {
    $pelitilaUrl = 'Pelitila.php?id=' . $peliId;
    $tilastotUrl = 'Tilastot.php';
    $pelaajatUrl = 'pelaajat.php';
}

// Lisätään pelin ID osoitteeseen, jos sitä ei vielä ole.
if (!isset($_GET['id'])) {
    header('Location: ' . $pelitilaUrl);
    exit;
}

// Haetaan pelin erät.
$sql = "SELECT id, eran_numero FROM erat
        WHERE peli_id = $peliId
        ORDER BY eran_numero";
$result = mysqli_query($mysqli, $sql);

$eras = [];

while ($row = mysqli_fetch_assoc($result)) {
    $eras[] = $row;
}

// Jos pelissä ei ole vielä eriä, luodaan ensimmäinen erä.
if (empty($eras)) {
    $eraNumero = 1;

    $sql = "INSERT INTO erat (eran_numero, peli_id)
            VALUES ($eraNumero, $peliId)";
    mysqli_query($mysqli, $sql);

    $eras[] = [
        'id' => mysqli_insert_id($mysqli),
        'eran_numero' => $eraNumero
    ];
}

// Haetaan viimeisin erä.
$latestEra = $eras[count($eras) - 1];
$latestEraNumero = (int) $latestEra['eran_numero'];

// Valitaan URL-osoitteessa annettu erä tai viimeisin erä.
if (isset($_GET['era'])) {
    $eraNumero = filter_var($_GET['era'], FILTER_VALIDATE_INT);
} else {
    $eraNumero = $latestEraNumero;
}

if ($eraNumero === false || $eraNumero < 1) {
    http_response_code(400);
    $navbarBasePath = $stylesBasePath;
    ?>
        <!doctype html>
        <html lang="fi">

        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Pelitila</title>
            <link rel="stylesheet" href="<?= $stylesBasePath ?>css/header.css">
            <link rel="stylesheet" href="<?= $stylesBasePath ?>css/page-layout.css">
            <link rel="stylesheet"
                href="<?= $stylesBasePath ?>css/pelitila.css?v=<?= filemtime(__DIR__ . '/../css/pelitila.css') ?>">
        </head>

        <body>
            <div class="app-shell">
                <?php include __DIR__ . '/../components/navbar.php'; ?>
                <?php include __DIR__ . '/../components/header.php'; ?>
                <main class="pelitila-tyhja">
                    <h2>Erää ei löytynyt</h2>
                    <a class="seuraavaEraNappi" href="<?= $stylesBasePath ?>index.php?page=pelaajat">Siirry Pelaajat-sivulle</a>
                </main>
            </div>
        </body>

        </html>
        <?php
        return;
}

// Etsitään valittu erä.
$era = null;

foreach ($eras as $row) {
    if ((int) $row['eran_numero'] === $eraNumero) {
        $era = $row;
        break;
    }
}

if (!$era) {
    http_response_code(404);

    $navbarBasePath = $stylesBasePath;
    ?>
    <!doctype html>
    <html lang="fi">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Pelitila</title>
        <link rel="stylesheet" href="<?= $stylesBasePath ?>css/header.css">
        <link rel="stylesheet" href="<?= $stylesBasePath ?>css/page-layout.css">
        <link rel="stylesheet"
            href="<?= $stylesBasePath ?>css/pelitila.css?v=<?= filemtime(__DIR__ . '/../css/pelitila.css') ?>">
    </head>

    <body>
        <div class="app-shell">
            <?php include __DIR__ . '/../components/navbar.php'; ?>
            <?php include __DIR__ . '/../components/header.php'; ?>
            <main class="pelitila-tyhja">
                <h2>Erää ei löytynyt</h2>
                <a class="seuraavaEraNappi" href="<?= $stylesBasePath ?>index.php?page=pelaajat">Siirry Pelaajat-sivulle</a>
            </main>
        </div>
    </body>

    </html>
    <?php
    return;
}


$eraId = (int) $era['id'];
$eraNumero = (int) $era['eran_numero'];
$selectedEraUrl = $pelitilaUrl . '&era=' . $eraNumero;

// Haetaan erän voittomaalien määrä asetuksista.
$sql = "SELECT voittomaalit FROM peliasetukset WHERE id = 1";
$result = mysqli_query($mysqli, $sql);
$settings = mysqli_fetch_assoc($result);

$winningGoals = (int) ($settings['voittomaalit'] ?? 0);

if ($winningGoals < 1) {
    http_response_code(500);
    exit('Erän voittomaalimäärää ei ole määritetty asetuksissa.');
}

// Haetaan joukkueiden maalit valitussa erässä.
$teamScores = [1 => 0, 2 => 0];

$sql = "SELECT peli_tiimi.tiimit_id, COUNT(*) AS maalit
        FROM maalit
        JOIN peli_tiimi ON peli_tiimi.id = maalit.peli_tiimi_id
        WHERE peli_tiimi.peli_id = $peliId
        AND maalit.erat_id = $eraId
        GROUP BY peli_tiimi.tiimit_id";

$result = mysqli_query($mysqli, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $teamScores[(int) $row['tiimit_id']] = (int) $row['maalit'];
}

// Tarkistetaan, onko erä päättynyt ja kumpi joukkue voitti.
$roundWinner = null;

if ($teamScores[1] >= $winningGoals || $teamScores[2] >= $winningGoals) {
    if ($teamScores[1] > $teamScores[2]) {
        $roundWinner = 1;
    } elseif ($teamScores[2] > $teamScores[1]) {
        $roundWinner = 2;
    }
}

function canResumeWithLineup(mysqli $db, int $gameId): bool
{
    $result = $db->execute_query(
        'SELECT COUNT(DISTINCT tiimit_id)
         FROM peli_tiimi
         WHERE peli_id = ? AND kokoonpanossa = 1 AND tiimit_id IN (1, 2)',
        [$gameId]
    );

    return (int) $result->fetch_row()[0] === 2;
}

$jatkamisenEste = 'Peliä ei voi jatkaa, koska toisesta joukkueesta puuttuu pelaaja.';

// Käsitellään lomakkeiden lähettämät toiminnot.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfIsValid('pelitila', $_POST['token'] ?? null)) {
        http_response_code(403);
        exit('Toiminto ei ole sallittu.');
    }

    $action = $_POST['action'] ?? '';

    // Päättyneen pelin voi jatkaa pelitilalta.
    if ($action === 'resume_game') {
        if (!$peliPaattynyt) {
            http_response_code(400);
            exit('Vain päättynyttä peliä voi jatkaa.');
        }

        $mysqli->begin_transaction();
        try {
            $currentGame = $mysqli->execute_query(
                'SELECT status FROM peli WHERE id = ? FOR UPDATE',
                [$peliId]
            )->fetch_assoc();

            if (!$currentGame || !in_array((int) $currentGame['status'], [2, 3], true)) {
                throw new DomainException('Vain päättynyttä peliä voi jatkaa.');
            }
            if (!canResumeWithLineup($mysqli, $peliId)) {
                throw new DomainException($jatkamisenEste);
            }

            $mysqli->execute_query('UPDATE peli SET status = 1 WHERE id = ?', [$peliId]);
            $mysqli->commit();
        } catch (DomainException $error) {
            $mysqli->rollback();
            http_response_code(409);
            exit($error->getMessage());
        } catch (Throwable $error) {
            $mysqli->rollback();
            throw $error;
        }

        header('Location: ' . $selectedEraUrl);
        exit;
    }


    // Maalin lisääminen tai poistaminen.
    if ($action === 'add_goal' || $action === 'remove_goal') {
        $peliTiimiId = filter_var($_POST['peli_tiimi_id'] ?? null, FILTER_VALIDATE_INT);

        if ($peliTiimiId === false || $peliTiimiId < 1) {
            http_response_code(400);
            exit('Virheellinen pelaaja.');
        }

        // Tarkistetaan, että pelaaja kuuluu tähän peliin.
        $sql = "SELECT id FROM peli_tiimi
                WHERE id = $peliTiimiId AND peli_id = $peliId AND kokoonpanossa = 1";
        $result = mysqli_query($mysqli, $sql);
        $membership = mysqli_fetch_assoc($result);

        if (!$membership) {
            http_response_code(400);
            exit('Virheellinen pelaaja.');
        }

        if ($action === 'add_goal') {
            // Uusia maaleja ei voi lisätä päättyneeseen erään.
            if ($roundWinner !== null) {
                http_response_code(400);
                exit('Erä on päättynyt. Siirry seuraavaan erään ennen uusien maalien lisäämistä.');
            }

            $sql = "INSERT INTO maalit (peli_tiimi_id, erat_id)
                    VALUES ($peliTiimiId, $eraId)";
            mysqli_query($mysqli, $sql);
        } else {
            // Haetaan pelaajan viimeisin maali tästä erästä.
            $sql = "SELECT id FROM maalit
                    WHERE peli_tiimi_id = $peliTiimiId
                    AND erat_id = $eraId
                    ORDER BY id DESC LIMIT 1";
            $result = mysqli_query($mysqli, $sql);
            $lastGoal = mysqli_fetch_assoc($result);

            // Poistetaan viimeisin maali, jos sellainen löytyy.
            if ($lastGoal) {
                $goalId = (int) $lastGoal['id'];

                $sql = "DELETE FROM maalit WHERE id = $goalId";
                mysqli_query($mysqli, $sql);
            }
        }

    } elseif ($action === 'reset_team') {
        // Nollataan valitun joukkueen maalit tästä erästä.
        $teamId = filter_var($_POST['team_id'] ?? null, FILTER_VALIDATE_INT);

        if (!in_array($teamId, [1, 2], true)) {
            http_response_code(400);
            exit('Virheellinen joukkue.');
        }

        $sql = "DELETE maalit FROM maalit
                JOIN peli_tiimi ON peli_tiimi.id = maalit.peli_tiimi_id
                WHERE peli_tiimi.peli_id = $peliId
                AND peli_tiimi.tiimit_id = $teamId
                AND maalit.erat_id = $eraId";
        mysqli_query($mysqli, $sql);

    } elseif ($action === 'next_round') {
        // Seuraava erä voidaan aloittaa vain, kun viimeisin erä on voitettu.
        if ($eraNumero !== $latestEraNumero || $roundWinner === null) {
            http_response_code(400);
            exit('Seuraavaa erää ei voi aloittaa ennen nykyisen erän päättymistä.');
        }

        $nextEraNumber = $latestEraNumero + 1;

        $sql = "INSERT INTO erat (eran_numero, peli_id)
                VALUES ($nextEraNumber, $peliId)
                ON DUPLICATE KEY UPDATE id = id";
        mysqli_query($mysqli, $sql);

    } elseif ($action === 'finish_game') {
        // Merkitään peli päättyneeksi.
        $sql = "UPDATE peli SET status = 2 WHERE id = $peliId";
        mysqli_query($mysqli, $sql);

        header('Location: ' . $tilastotUrl);
        exit;

    } else {
        http_response_code(400);
        exit('Virheellinen toiminto.');
    }

    // Päivitetään sivu, jotta lomaketta ei lähetetä uudelleen.
    if ($action === 'next_round') {
        header('Location: ' . $pelitilaUrl);
    } else {
        header('Location: ' . $selectedEraUrl);
    }
    exit;
}

$jatkaminenEstetty = $peliPaattynyt && !canResumeWithLineup($mysqli, $peliId);

// Käynnissä olevan pelin pelaajalistoissa näytetään nykyinen kokoonpano.
$kokoonpanoEhto = 'peli_tiimi.kokoonpanossa = 1';
if ($peliPaattynyt) {
    $kokoonpanoEhto .= ' OR EXISTS (
        SELECT 1 FROM maalit WHERE maalit.peli_tiimi_id = peli_tiimi.id
    )';
}

// Haetaan punaisten pelaajat ja heidän maalinsa.
$sql = "SELECT peli_tiimi.id AS peli_tiimi_id,
        IF(pelaajat.anonymisoitu = 1, 'Anonyymi pelaaja', pelaajat.nimi) AS nimi,
        (SELECT COUNT(*) FROM maalit
         WHERE maalit.peli_tiimi_id = peli_tiimi.id) AS kokonaismaalit,
        (SELECT COUNT(*) FROM maalit
         WHERE maalit.peli_tiimi_id = peli_tiimi.id
         AND maalit.erat_id = $eraId) AS eranmaalit
        FROM peli_tiimi
        JOIN pelaajat ON pelaajat.id = peli_tiimi.pelaajat_id
        WHERE peli_tiimi.peli_id = $peliId
        AND peli_tiimi.tiimit_id = 1
        AND ($kokoonpanoEhto)
        ORDER BY pelaajat.id";

$punaiset = mysqli_query($mysqli, $sql);

// Haetaan mustien pelaajat ja heidän maalinsa.
$sql = "SELECT peli_tiimi.id AS peli_tiimi_id,
        IF(pelaajat.anonymisoitu = 1, 'Anonyymi pelaaja', pelaajat.nimi) AS nimi,
        (SELECT COUNT(*) FROM maalit
         WHERE maalit.peli_tiimi_id = peli_tiimi.id) AS kokonaismaalit,
        (SELECT COUNT(*) FROM maalit
         WHERE maalit.peli_tiimi_id = peli_tiimi.id
         AND maalit.erat_id = $eraId) AS eranmaalit
        FROM peli_tiimi
        JOIN pelaajat ON pelaajat.id = peli_tiimi.pelaajat_id
        WHERE peli_tiimi.peli_id = $peliId
        AND peli_tiimi.tiimit_id = 2
        AND ($kokoonpanoEhto)
        ORDER BY pelaajat.id";

$mustat = mysqli_query($mysqli, $sql);
?>

<!DOCTYPE html>
<html lang="fi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelitila</title>
    <base href="<?= $stylesBasePath ?>sivustot/">

    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/page-layout.css">
    <link rel="stylesheet" href="../css/asetukset.css">
    <link rel="stylesheet" href="../css/pelitila.css">
    <link rel="icon" type="image/x-icon" href="../assets/favicon/favicon.ico">
</head>

<body>
    <div class="app-shell">
        <?php include __DIR__ . '/../components/navbar.php'; ?>
        <?php include __DIR__ . '/../components/header.php'; ?>

        <main>
            <!-- Erän valinta ja pistetaulu. -->
            <div class="pelitaulu<?= $peliStatus === 0 || $jatkaminenEstetty ? ' pelitaulu--tilaviesti' : '' ?>">
                <div class="eranumero">
                    <nav class="eraNav" aria-label="Valitse erä">

                        <?php foreach ($eras as $row) { ?>
                            <?php $availableEraNumber = (int) $row['eran_numero']; ?>

                            <a class="eraNappi <?= $eraNumero === $availableEraNumber ? 'eraNappi--active' : '' ?>"
                                href="<?= htmlspecialchars($pelitilaUrl . '&era=' . $availableEraNumber, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $eraNumero === $availableEraNumber ? 'aria-current="page"' : '' ?>>
                                Erä <?= $availableEraNumber ?>
                            </a>
                        <?php } ?>

                        <?php if ($roundWinner !== null && $peliKaynnissa && $eraNumero === $latestEraNumero) { ?>
                            <form method="post" class="eraNextForm"
                                action="<?= htmlspecialchars($selectedEraUrl, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="token"
                                    value="<?= htmlspecialchars(csrfToken('pelitila'), ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" name="action" value="next_round" class="seuraavaEraNappi">
                                    Seuraava erä
                                </button>
                            </form>
                        <?php } ?>
                    </nav>

                    <?php if ($roundWinner !== null) { ?>
                        <div class="eranVoittaja <?= $roundWinner === 1 ? 'eranVoittaja--punaiset' : 'eranVoittaja--mustat' ?>"
                            role="status">
                            <span>
                                <?= $roundWinner === 1 ? 'Punaiset' : 'Mustat' ?> voittivat erän <?= $eraNumero ?>
                            </span>
                        </div>
                    <?php } ?>
                </div>
                <!-- pistetaulu-->
                <div class="pistetaulu">
                    <p class="pistetauluPunainen">PUNAISET</p>
                    <p class="pistetauluMaalitPunainen"><?= $teamScores[1] ?></p>
                    <p class="pistetauluMaalitViiva">-</p>
                    <p class="pistetauluMaalitMusta"><?= $teamScores[2] ?></p>
                    <p class="pistetauluMusta">MUSTAT</p>
                </div>
                <!-- Pelin lopettaminen. -->
                <div class="LopetusNappiDiv">
                    <?php if ($jatkaminenEstetty) { ?>
                        <div class="peliAloitusSisalto" role="status">
                            <p><?= $jatkamisenEste ?></p>
                        </div>
                    <?php } elseif ($peliPaattynyt) { ?>
                        <form method="post" action="<?= htmlspecialchars($pelitilaUrl, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="token"
                                value="<?= htmlspecialchars(csrfToken('pelitila'), ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" name="action" value="resume_game" class="lopetusnappi">
                                <p>Jatka peliä</p>
                            </button>
                        </form>
                    <?php } elseif ($peliVainKatselu && $peliStatus === 0) { ?>
                        <div class="peliAloitusSisalto" role="status">
                            <p><?= $peliTilaviesti ?></p>
                            <a class="peliAloitusLinkki" href="<?= htmlspecialchars($pelaajatUrl, ENT_QUOTES, 'UTF-8') ?>">
                                <img src="../assets/lucide/play.svg" alt="">
                                Pelaajat-sivulle
                            </a>
                        </div>
                    <?php } elseif ($peliVainKatselu) { ?>
                        <p role="status"><?= $peliTilaviesti ?></p>
                    <?php } else { ?>
                        <form method="post" action="<?= htmlspecialchars($pelitilaUrl, ENT_QUOTES, 'UTF-8') ?>"
                            data-confirm-game-end>
                            <input type="hidden" name="token"
                                value="<?= htmlspecialchars(csrfToken('pelitila'), ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" name="action" value="finish_game" class="lopetusnappi">
                                <p>Lopeta</p>
                            </button>
                        </form>
                    <?php } ?>
                </div>
            </div>

            <!-- Joukkueiden pelaajat ja maalit. -->
            <div class="PisteidenJako">
                <div class="PunainenJoukkue">
                    <div class="PunainenJoukkueOtsikko">
                        <span>PUNAISET</span>

                        <form method="post" class="MaalinForm">
                            <input type="hidden" name="token"
                                value="<?= htmlspecialchars(csrfToken('pelitila'), ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="action" value="reset_team">
                            <input type="hidden" name="team_id" value="1">
                            <button class="JoukkueOtsikkoNappi" type="submit" aria-label="Nollaa punaisten maalit"
                                <?= $peliVainKatselu ? 'disabled' : '' ?>>↺</button>
                        </form>
                    </div>

                    <div class="PelaajaLista">
                        <div class="PunainenPelaajaPisteet">
                            <p>PELAAJA</p>
                            <p>Maalit</p>
                        </div>

                        <?php $playerNumber = 0; ?>

                        <?php while ($row = mysqli_fetch_assoc($punaiset)) { ?>
                            <?php $playerNumber++; ?>

                            <div class="PunainenPelaaja">
                                <p class="PelaajaNumero"><?= $playerNumber ?></p>
                                <p class="PelaajaTeksti"><?= htmlspecialchars($row['nimi'], ENT_QUOTES, 'UTF-8') ?></p>

                                <p class="PelaajanPisteet" data-round-goals="<?= (int) $row['eranmaalit'] ?>">
                                    <?= (int) $row['kokonaismaalit'] ?>
                                </p>

                                <form method="post" class="MaalinForm">
                                    <input type="hidden" name="token"
                                        value="<?= htmlspecialchars(csrfToken('pelitila'), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="peli_tiimi_id" value="<?= (int) $row['peli_tiimi_id'] ?>">

                                    <button class="MaalinButton" type="submit" name="action" value="remove_goal"
                                        <?= $peliVainKatselu ? 'disabled' : '' ?>>
                                        <p>-1</p>
                                    </button>

                                    <button class="MaalinButton" type="submit" name="action" value="add_goal"
                                        <?= $peliVainKatselu || $roundWinner !== null ? 'disabled' : '' ?>>
                                        <p>+1</p>
                                    </button>
                                </form>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="MustaJoukkue">
                    <div class="MustaJoukkueOtsikko">
                        <span>MUSTAT</span>

                        <form method="post" class="MaalinForm">
                            <input type="hidden" name="token"
                                value="<?= htmlspecialchars(csrfToken('pelitila'), ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="action" value="reset_team">
                            <input type="hidden" name="team_id" value="2">
                            <button class="JoukkueOtsikkoNappi" type="submit" aria-label="Nollaa mustien maalit"
                                <?= $peliVainKatselu ? 'disabled' : '' ?>>↺</button>
                        </form>
                    </div>

                    <div class="PelaajaLista">
                        <div class="MustaPelaajaPisteet">
                            <p>PELAAJA</p>
                            <p>Maalit</p>
                        </div>

                        <?php $playerNumber = 0; ?>

                        <?php while ($row = mysqli_fetch_assoc($mustat)) { ?>
                            <?php $playerNumber++; ?>

                            <div class="MustaPelaaja">
                                <p class="PelaajaNumero"><?= $playerNumber ?></p>
                                <p class="PelaajaTeksti"><?= htmlspecialchars($row['nimi'], ENT_QUOTES, 'UTF-8') ?></p>

                                <p class="PelaajanPisteet" data-round-goals="<?= (int) $row['eranmaalit'] ?>">
                                    <?= (int) $row['kokonaismaalit'] ?>
                                </p>

                                <form method="post" class="MaalinForm">
                                    <input type="hidden" name="token"
                                        value="<?= htmlspecialchars(csrfToken('pelitila'), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="peli_tiimi_id" value="<?= (int) $row['peli_tiimi_id'] ?>">

                                    <button class="MaalinButton" type="submit" name="action" value="remove_goal"
                                        <?= $peliVainKatselu ? 'disabled' : '' ?>>
                                        <p>-1</p>
                                    </button>

                                    <button class="MaalinButton" type="submit" name="action" value="add_goal"
                                        <?= $peliVainKatselu || $roundWinner !== null ? 'disabled' : '' ?>>
                                        <p>+1</p>
                                    </button>
                                </form>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../js/pelitila.js?v=<?= filemtime(__DIR__ . '/../js/pelitila.js') ?>" defer></script>
</body>

</html>