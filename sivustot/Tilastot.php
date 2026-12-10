<?php

$mysqli = require __DIR__ . '/../config/db.php';
$pageTitle = 'Tilastot';
$stylesBasePath = htmlspecialchars($assetBasePath ?? '../', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

// Haetaan URL:ssa annettu peli tai oletuksena uusin peli.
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

if (!$peli) {
    http_response_code(404);
    exit('Peliä ei löytynyt tietokannasta.');
}

$peliId = (int) $peli['id'];

// Haetaan pelin joukkueiden kokonaismaalit.
$teamScoreStmt = mysqli_prepare(
    $mysqli,
    "SELECT tiimit.nimi, COUNT(maalit.id) AS maalit
    FROM tiimit
    LEFT JOIN peli_tiimi ON peli_tiimi.tiimit_id = tiimit.id AND peli_tiimi.peli_id = ?
    LEFT JOIN maalit ON maalit.peli_tiimi_id = peli_tiimi.id
    WHERE tiimit.id IN (1, 2)
    GROUP BY tiimit.id, tiimit.nimi
    ORDER BY tiimit.id"
);
mysqli_stmt_bind_param($teamScoreStmt, 'i', $peliId);
mysqli_stmt_execute($teamScoreStmt);
$teamScores = mysqli_stmt_get_result($teamScoreStmt);

// Haetaan pelaajien kaikkien erien maalit tilastotaulukkoon.
$playerStmt = mysqli_prepare(
    $mysqli,
    "SELECT tiimit.nimi AS joukkue, pelaajat.nimi AS pelaaja, COUNT(maalit.id) AS maalit
    FROM peli_tiimi
    JOIN pelaajat ON pelaajat.id = peli_tiimi.pelaajat_id
    JOIN tiimit ON tiimit.id = peli_tiimi.tiimit_id
    LEFT JOIN maalit ON maalit.peli_tiimi_id = peli_tiimi.id
    WHERE peli_tiimi.peli_id = ?
    GROUP BY peli_tiimi.id, tiimit.nimi, pelaajat.nimi
    ORDER BY tiimit.id, pelaajat.nimi"
);
mysqli_stmt_bind_param($playerStmt, 'i', $peliId);
mysqli_stmt_execute($playerStmt);
$players = mysqli_stmt_get_result($playerStmt);

// Kootaan joukkueiden pistetiedot esitettävää tulosta varten.
$scoreRows = [];
while ($row = mysqli_fetch_assoc($teamScores)) {
    $scoreRows[] = $row;
}
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salibandy - Tilastot</title>
    <base href="<?= $stylesBasePath ?>sivustot/">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/page-layout.css">
    <style>
        .statistics {
            max-width: 900px;
            margin: 24px auto;
            padding: 24px;
            background: #fff;
            border: 1px solid #e1e5eb;
            border-radius: 12px;
        }

        .statistics__score {
            margin: 16px 0 24px;
            font-size: 32px;
            font-weight: 700;
            text-align: center;
        }

        .statistics table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .statistics th,
        .statistics td {
            padding: 10px;
            border-bottom: 1px solid #e1e5eb;
        }
    </style>
</head>

<body>
    <div class="app-shell">
        <?php include __DIR__ . '/../components/navbar.php'; ?>
        <?php include __DIR__ . '/../components/header.php'; ?>

        <main>
            <!-- Näytetään pelin tunniste, loppupisteet ja pelaajien maalit. -->
            <section class="statistics">
                <h2>Pelin <?= $peliId ?> tilastot</h2>
                <div class="statistics__score">
                    <?= htmlspecialchars($scoreRows[0]['nimi'] ?? 'Punaiset', ENT_QUOTES, 'UTF-8') ?>
                    <?= (int) ($scoreRows[0]['maalit'] ?? 0) ?> -
                    <?= (int) ($scoreRows[1]['maalit'] ?? 0) ?>
                    <?= htmlspecialchars($scoreRows[1]['nimi'] ?? 'Mustat', ENT_QUOTES, 'UTF-8') ?>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Joukkue</th>
                            <th>Pelaaja</th>
                            <th>Maalit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($players)) { ?>
                            <tr>
                                <td><?= htmlspecialchars($row['joukkue'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['pelaaja'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= (int) $row['maalit'] ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</body>
</html>
