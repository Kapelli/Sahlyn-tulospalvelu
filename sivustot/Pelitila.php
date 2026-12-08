<?php
// Sivun otsikko ja tietokantayhteys.
$pageTitle = 'Pelitila';
require_once __DIR__ . "/../Evaste/session.php";

if (($_SESSION["rooli"] ?? "") !== "admin") {
    http_response_code(403);
    exit("Pääsy estetty.");
}
$mysqli = require __DIR__ . '/../database/db.php';

// Käytetään URL-osoitteessa annettua pelin ID:tä tai oletuksena uusinta peliä.
if (isset($_GET['id'])) {
    $peliId = filter_var($_GET['id'], FILTER_VALIDATE_INT);

    if ($peliId === false || $peliId < 1) {
        http_response_code(400);
        exit('Virheellinen pelin ID.');
    }

    $peliStmt = mysqli_prepare($mysqli, "SELECT id, status FROM peli WHERE id = ?");
    mysqli_stmt_bind_param($peliStmt, 'i', $peliId);
    mysqli_stmt_execute($peliStmt);
    $peli = mysqli_fetch_assoc(mysqli_stmt_get_result($peliStmt));
} else {
    $peliResult = mysqli_query($mysqli, "SELECT id, status FROM peli ORDER BY id DESC LIMIT 1");
    $peli = mysqli_fetch_assoc($peliResult);
}

// Jos peliä ei löydy annetaan virheilmoitus
if (!$peli) {
    http_response_code(404);
    exit('Peliä ei löytynyt tietokannasta.');
}

$peliId = (int) $peli['id'];
$peliStatus = (int) $peli['status'];
$peliPaattynyt = $peliStatus === 3;
$stylesBasePath = htmlspecialchars($assetBasePath ?? '../', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

// Muodostetaan pelitilan ja tilastosivun osoitteet sekä säilytetään pelin ID URL:ssa.
$frontController = basename($_SERVER['SCRIPT_NAME']) === 'index.php';
$pelitilaUrl = $frontController
    ? $_SERVER['SCRIPT_NAME'] . '?page=pelitila&id=' . $peliId
    : 'Pelitila.php?id=' . $peliId;
$tilastotUrl = $frontController
    ? $_SERVER['SCRIPT_NAME'] . '?page=tilastot&id=' . $peliId
    : '../index.php?page=tilastot&id=' . $peliId;

if (!isset($_GET['id'])) {
    header('Location: ' . $pelitilaUrl);
    exit;
}

// Haetaan pelin erät. Jos erää ei ole vielä, luodaan ensimmäinen.
$eras = [];
$eraResult = mysqli_query($mysqli, "SELECT id, eran_numero FROM erat WHERE peli_id = $peliId ORDER BY eran_numero");
while ($row = mysqli_fetch_assoc($eraResult)) {
    $eras[] = $row;
}

if (empty($eras)) {
    $eraNumero = 1;
    $eraStmt = mysqli_prepare($mysqli, "INSERT INTO erat (eran_numero, peli_id) VALUES (?, ?)");
    mysqli_stmt_bind_param($eraStmt, 'ii', $eraNumero, $peliId);
    mysqli_stmt_execute($eraStmt);

    $eras[] = [
        'id' => mysqli_insert_id($mysqli),
        'eran_numero' => $eraNumero,
    ];
}

$latestEra = $eras[count($eras) - 1];
$latestEraNumero = (int) $latestEra['eran_numero'];
$eraNumero = isset($_GET['era'])
    ? filter_var($_GET['era'], FILTER_VALIDATE_INT)
    : $latestEraNumero;

if ($eraNumero === false || $eraNumero < 1) {
    http_response_code(400);
    exit('Virheellinen erän numero.');
}

$era = null;
foreach ($eras as $availableEra) {
    if ((int) $availableEra['eran_numero'] === $eraNumero) {
        $era = $availableEra;
        break;
    }
}

if (!$era) {
    http_response_code(404);
    exit('Erää ei löytynyt tästä pelistä.');
}

$eraId = (int) $era['id'];
$eraNumero = (int) $era['eran_numero'];
$selectedEraUrl = $pelitilaUrl . '&era=' . $eraNumero;

// Haetaan erän voittomaalimäärä peliasetuksista.
$settingsResult = mysqli_query($mysqli, "SELECT voittomaalit FROM peliasetukset WHERE id = 1");
$gameSettings = mysqli_fetch_assoc($settingsResult);
$winningGoals = (int) ($gameSettings['voittomaalit'] ?? 0);

if ($winningGoals < 1) {
    http_response_code(500);
    exit('Erän voittomaalimäärää ei ole määritetty asetuksissa.');
}

// Lasketaan valitun erän pisteet ja voittaja ennen muutosten käsittelyä.
$teamScores = [1 => 0, 2 => 0];
$scoreResult = mysqli_query(
    $mysqli,
    "SELECT peli_tiimi.tiimit_id, COUNT(*) AS maalit
    FROM maalit
    JOIN peli_tiimi ON peli_tiimi.id = maalit.peli_tiimi_id
    WHERE peli_tiimi.peli_id = $peliId AND maalit.erat_id = $eraId
    GROUP BY peli_tiimi.tiimit_id"
);
while ($score = mysqli_fetch_assoc($scoreResult)) {
    $teamScores[(int) $score['tiimit_id']] = (int) $score['maalit'];
}

$roundWinner = null;
if ($teamScores[1] >= $winningGoals || $teamScores[2] >= $winningGoals) {
    if ($teamScores[1] > $teamScores[2]) {
        $roundWinner = 1;
    } elseif ($teamScores[2] > $teamScores[1]) {
        $roundWinner = 2;
    }
}

// Käsitellään maalipainikkeiden lähettämät lomakkeet.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Päättyneen pelin tietoja ei saa enää muuttaa.
    if ($peliPaattynyt) {
        http_response_code(403);
        exit('Peli on päättynyt. Maaleja ei voi enää muuttaa.');
    }

    if ($action === 'add_goal' || $action === 'remove_goal') {
        $peliTiimiId = filter_var($_POST['peli_tiimi_id'] ?? null, FILTER_VALIDATE_INT);

        if ($peliTiimiId === false) {
            http_response_code(400);
            exit('Virheellinen pelaaja.');
        }

        // Varmistetaan, että pelaaja kuuluu parhaillaan käsiteltävään peliin.
        $membershipStmt = mysqli_prepare($mysqli, "SELECT id, tiimit_id FROM peli_tiimi WHERE id = ? AND peli_id = ?");
        mysqli_stmt_bind_param($membershipStmt, 'ii', $peliTiimiId, $peliId);
        mysqli_stmt_execute($membershipStmt);
        $membership = mysqli_fetch_assoc(mysqli_stmt_get_result($membershipStmt));

        if (!$membership) {
            http_response_code(400);
            exit('Virheellinen pelaaja.');
        }

        if ($action === 'add_goal') {
            if ($roundWinner !== null) {
                http_response_code(400);
                exit('Erä on päättynyt. Siirry seuraavaan erään ennen uusien maalien lisäämistä.');
            }

            // Tallennetaan yksi maali valittuun erään.
            $goalStmt = mysqli_prepare($mysqli, "INSERT INTO maalit (peli_tiimi_id, erat_id) VALUES (?, ?)");
            mysqli_stmt_bind_param($goalStmt, 'ii', $peliTiimiId, $eraId);
            mysqli_stmt_execute($goalStmt);
        } else {
            // Poistetaan pelaajan viimeisin maali tästä erästä, jos sellainen on.
            $lastGoalResult = mysqli_query(
                $mysqli,
                "SELECT id FROM maalit
                WHERE peli_tiimi_id = $peliTiimiId AND erat_id = $eraId
                ORDER BY id DESC LIMIT 1"
            );
            $lastGoal = mysqli_fetch_assoc($lastGoalResult);

            if ($lastGoal) {
                $goalId = (int) $lastGoal['id'];
                $deleteStmt = mysqli_prepare($mysqli, "DELETE FROM maalit WHERE id = ?");
                mysqli_stmt_bind_param($deleteStmt, 'i', $goalId);
                mysqli_stmt_execute($deleteStmt);
            }
        }
    } elseif ($action === 'reset_team') {
        // Tyhjennetään valitun joukkueen maalit valitusta erästä.
        $teamId = filter_var($_POST['team_id'] ?? null, FILTER_VALIDATE_INT);

        if (!in_array($teamId, [1, 2], true)) {
            http_response_code(400);
            exit('Virheellinen joukkue.');
        }

        $resetStmt = mysqli_prepare(
            $mysqli,
            "DELETE maalit FROM maalit
            JOIN peli_tiimi ON peli_tiimi.id = maalit.peli_tiimi_id
            WHERE peli_tiimi.peli_id = ? AND peli_tiimi.tiimit_id = ? AND maalit.erat_id = ?"
        );
        mysqli_stmt_bind_param($resetStmt, 'iii', $peliId, $teamId, $eraId);
        mysqli_stmt_execute($resetStmt);
    } elseif ($action === 'next_round') {
        if ($eraNumero !== $latestEraNumero || $roundWinner === null) {
            http_response_code(400);
            exit('Seuraavaa erää ei voi aloittaa ennen nykyisen erän päättymistä.');
        }

        $nextEraNumber = $latestEraNumero + 1;
        $nextEraStmt = mysqli_prepare(
            $mysqli,
            "INSERT INTO erat (eran_numero, peli_id)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE id = id"
        );
        mysqli_stmt_bind_param($nextEraStmt, 'ii', $nextEraNumber, $peliId);
        mysqli_stmt_execute($nextEraStmt);
    } elseif ($action === 'finish_game') {
        // Merkitään peli päättyneeksi; maalit on tallennettu tietokantaan painallusten yhteydessä.
        $finishStmt = mysqli_prepare($mysqli, "UPDATE peli SET status = 3 WHERE id = ?");
        mysqli_stmt_bind_param($finishStmt, 'i', $peliId);
        mysqli_stmt_execute($finishStmt);

        header('Location: ' . $tilastotUrl);
        exit;
    } else {
        http_response_code(400);
        exit('Virheellinen toiminto.');
    }

    // Estetään saman toiminnon lähettäminen uudelleen sivun päivityksessä.
    header('Location: ' . ($action === 'next_round' ? $pelitilaUrl : $selectedEraUrl));
    exit;
}

// Haetaan pelaajien kokonaismaalit ja nykyisen erän maalit.
$sqlPlayers = "SELECT peli_tiimi.id AS peli_tiimi_id, pelaajat.nimi,
        (SELECT COUNT(*) FROM maalit WHERE maalit.peli_tiimi_id = peli_tiimi.id) AS kokonaismaalit,
        (SELECT COUNT(*) FROM maalit WHERE maalit.peli_tiimi_id = peli_tiimi.id AND maalit.erat_id = $eraId) AS eranmaalit
    FROM peli_tiimi
    JOIN pelaajat ON pelaajat.id = peli_tiimi.pelaajat_id
    WHERE peli_tiimi.peli_id = $peliId AND peli_tiimi.tiimit_id = %d
    ORDER BY pelaajat.id";
$punaiset = mysqli_query($mysqli, sprintf($sqlPlayers, 1));
$mustat = mysqli_query($mysqli, sprintf($sqlPlayers, 2));
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelitila</title>
    <base href="<?= $stylesBasePath ?>sivustot/">
    <!-- Sivun ulkoasuun tarvittavat tyylitiedostot. -->
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/page-layout.css">
    <link rel="stylesheet" href="../css/asetukset.css">
    <link rel="stylesheet" href="../css/pelitila.css">
</head>

<body>
    <div class="app-shell">
        <!-- Näytetään sovelluksen navigaatio ja sivun yläpalkki. -->
        <?php include __DIR__ . '/../components/navbar.php'; ?>
        <?php include __DIR__ . '/../components/header.php'; ?>
        <main>
        <!-- Pelin eränumero ja joukkueiden yhteispisteet. -->
        <div class="pelitaulu">
            <div class="eranumero">
                <nav class="eraNav" aria-label="Valitse erä">
                    <?php foreach ($eras as $availableEra) { ?>
                        <?php $availableEraNumber = (int) $availableEra['eran_numero']; ?>
                        <a
                            class="eraNappi <?= $eraNumero === $availableEraNumber ? 'eraNappi--active' : '' ?>"
                            href="<?= htmlspecialchars($pelitilaUrl . '&era=' . $availableEraNumber, ENT_QUOTES, 'UTF-8') ?>"
                            <?= $eraNumero === $availableEraNumber ? 'aria-current="page"' : '' ?>>
                            Erä <?= $availableEraNumber ?>
                        </a>
                    <?php } ?>
                    <?php if ($roundWinner !== null && !$peliPaattynyt && $eraNumero === $latestEraNumero) { ?>
                        <form method="post" class="eraNextForm" action="<?= htmlspecialchars($selectedEraUrl, ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" name="action" value="next_round" class="seuraavaEraNappi">
                                Seuraava erä
                            </button>
                        </form>
                    <?php } ?>
                </nav>

                <?php if ($roundWinner !== null) { ?>
                    <div class="eranVoittaja <?= $roundWinner === 1 ? 'eranVoittaja--punaiset' : 'eranVoittaja--mustat' ?>" role="status">
                        <span><?= $roundWinner === 1 ? 'Punaiset' : 'Mustat' ?> voittivat erän <?= $eraNumero ?></span>
                    </div>
                <?php } ?>
            </div>

            <div class="pistetaulu">
                <p class="pistetauluPunainen">PUNAISET</p>
                <P class="pistetauluMaalitPunainen"><?= $teamScores[1] ?></P>
                <p class="pistetauluMaalitViiva">-</p>
                <P class="pistetauluMaalitMusta"><?= $teamScores[2] ?></P>
                <P class="pistetauluMusta">MUSTAT</P>
            </div>
        </div>

        <!-- Joukkueiden pelaajat ja pelaajakohtaiset maalit. -->
        <div class="PisteidenJako">
            <div class="PunainenJoukkue">
                <!-- Punaisten otsikko ja joukkueen pistetaulun nollaus. -->
                <div class="PunainenJoukkueOtsikko">
                    <span>PUNAISET</span>
                    <form method="post" class="MaalinForm">
                        <input type="hidden" name="action" value="reset_team">
                        <input type="hidden" name="team_id" value="1">
                        <button class="JoukkueOtsikkoNappi" type="submit" aria-label="Nollaa punaisten maalit"
                            <?= $peliPaattynyt ? 'disabled' : '' ?>>↺</button>
                    </form>
                </div>

                <div class="PelaajaLista">
                    <!-- Pelaajalistan sarakeotsikot. -->
                    <div class="PunainenPelaajaPisteet">
                        <p>PELAAJA</p>
                        <p>Maalit</p>
                    </div>

                    <!-- Luetaan punaiset pelaajat tietokantakyselyn tuloksista. -->
                    <?php $playerNumber = 0; ?>
                    <?php while ($row = mysqli_fetch_assoc($punaiset)) { ?>
                        <?php $playerNumber++; ?>
                        <div class="PunainenPelaaja">
                            <!-- Näytetään pelaajan tiedot turvallisesti HTML-tekstinä. -->
                            <p class="PelaajaNumero"><?= $playerNumber ?>
                            </p>
                            <p class="PelaajaTeksti"><?php echo htmlspecialchars($row['nimi'], ENT_QUOTES, 'UTF-8'); ?></p>

                            <!-- Pelaajan maalit sekä miinus- ja pluspainikkeet. -->
                            <p class="PelaajanPisteet" data-round-goals="<?= (int) $row['eranmaalit'] ?>"><?= (int) $row['kokonaismaalit'] ?></p>
                            <form method="post" class="MaalinForm">
                                <input type="hidden" name="peli_tiimi_id" value="<?= (int) $row['peli_tiimi_id'] ?>">
                                <button class="MaalinButton" type="submit" name="action" value="remove_goal"
                                    <?= $peliPaattynyt ? 'disabled' : '' ?>>
                                    <p>-1</p>
                                </button>
                                <button class="MaalinButton" type="submit" name="action" value="add_goal"
                                    <?= $peliPaattynyt || $roundWinner !== null ? 'disabled' : '' ?>>
                                    <p>+1</p>
                                </button>
                            </form>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <div class="MustaJoukkue">
                <!-- Mustien otsikko ja joukkueen pistetaulun nollaus. -->
                <div class="MustaJoukkueOtsikko">
                    <span>MUSTAT</span>
                    <form method="post" class="MaalinForm">
                        <input type="hidden" name="action" value="reset_team">
                        <input type="hidden" name="team_id" value="2">
                        <button class="JoukkueOtsikkoNappi" type="submit" aria-label="Nollaa mustien maalit"
                            <?= $peliPaattynyt ? 'disabled' : '' ?>>↺</button>
                    </form>
                </div>

                <div class="PelaajaLista">
                    <!-- Pelaajalistan sarakeotsikot. -->
                    <div class="MustaPelaajaPisteet">
                        <p>PELAAJA</p>
                        <p>Maalit</p>
                    </div>

                    <!-- Luetaan mustat pelaajat tietokantakyselyn tuloksista. -->
                    <?php $playerNumber = 0; ?>
                    <?php while ($row = mysqli_fetch_assoc($mustat)) { ?>
                        <?php $playerNumber++; ?>
                        <div class="MustaPelaaja">
                            <!-- Näytetään pelaajan tiedot turvallisesti HTML-tekstinä. -->
                            <p class="PelaajaNumero"><?= $playerNumber ?>
                            </p>
                            <p class="PelaajaTeksti"><?php echo htmlspecialchars($row['nimi'], ENT_QUOTES, 'UTF-8'); ?></p>

                            <!-- Pelaajan maalit sekä miinus- ja pluspainikkeet. -->
                            <p class="PelaajanPisteet" data-round-goals="<?= (int) $row['eranmaalit'] ?>"><?= (int) $row['kokonaismaalit'] ?></p>
                            <form method="post" class="MaalinForm">
                                <input type="hidden" name="peli_tiimi_id" value="<?= (int) $row['peli_tiimi_id'] ?>">
                                <button class="MaalinButton" type="submit" name="action" value="remove_goal"
                                    <?= $peliPaattynyt ? 'disabled' : '' ?>>
                                    <p>-1</p>
                                </button>
                                <button class="MaalinButton" type="submit" name="action" value="add_goal"
                                    <?= $peliPaattynyt || $roundWinner !== null ? 'disabled' : '' ?>>
                                    <p>+1</p>
                                </button>
                            </form>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <!-- Pelin lopetuspainike. -->
        <div class="LopetusNappiDiv">
            <?php if ($peliPaattynyt) { ?>
                <p role="status">Peli on päättynyt. Tulokset ovat katseltavissa.</p>
            <?php } else { ?>
                <form method="post" action="<?= htmlspecialchars($pelitilaUrl, ENT_QUOTES, 'UTF-8') ?>"
                    onsubmit="return confirm('Haluatko varmasti lopettaa pelin?');">
                    <button type="submit" name="action" value="finish_game" class="lopetusnappi">
                        <p>Lopeta</p>
                    </button>
                </form>
            <?php } ?>
        </div>
        </main>
    </div>
    <!-- Ladataan pelitilan pistelaskun JavaScript. -->
    <script src="../js/pelitila.js" defer></script>
</body>

</html>