<?php

$mysqli = require __DIR__ . '/../config/db.php';

// Seasons for the popup
$result = $mysqli->query("SELECT DISTINCT kausi FROM kaudet ORDER BY Kausi DESC");
$kaudet = array_column($result->fetch_all(MYSQLI_NUM), 0);

// Selected season: from the URL, otherwise the newest one
$valittu = $_GET['kausi'] ?? ($kaudet[0] ?? '');

// Only accept a value that really exists in the database
if (!in_array($valittu, $kaudet, true)) {
    $valittu = $kaudet[0] ?? '';
}


$viikonpaivat = ['Sunnuntai', 'Maanantai', 'Tiistai', 'Keskiviikko', 'Torstai', 'Perjantai', 'Lauantai'];

// Button label => MySQL WEEKDAY() number (0 = Monday ... 6 = Sunday)
$paivaValinnat = ['Ma' => 0, 'Ti' => 1, 'Ke' => 2, 'To' => 3, 'Pe' => 4, 'La' => 5, 'Su' => 6];

// Selected weekday: from the URL, otherwise "Kaikki"
$paiva = $_GET['paiva'] ?? 'Kaikki';
if ($paiva !== 'Kaikki' && !isset($paivaValinnat[$paiva])) {
    $paiva = 'Kaikki';
}

if ($paiva === 'Kaikki') {
    $stmt = $mysqli->prepare(
        "SELECT Paivamaara, PunainenMaalit, MustaMaalit
         FROM pelipaivat
         WHERE Kausi = ?
         ORDER BY Paivamaara DESC"
    );
    $stmt->bind_param("s", $valittu);
} else {
    $stmt = $mysqli->prepare(
        "SELECT Paivamaara, PunainenMaalit, MustaMaalit
         FROM pelipaivat
         WHERE Kausi = ? AND WEEKDAY(Paivamaara) = ?
         ORDER BY Paivamaara DESC"
    );
    $nro = $paivaValinnat[$paiva];
    $stmt->bind_param("si", $valittu, $nro);
}

$stmt->execute();
$pelit = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salibandy - Tilastot</title>
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/page-layout.css">
    <link rel="stylesheet" href="../css/Tilastot.css">

</head>

<body>
  
<div class="app-shell">
    <?php include __DIR__ . '/../components/navbar.php'; ?>
    <?php include __DIR__ . '/../components/header.php'; ?>
  
    <main>

<div id="TilastotMain">
    
<div id="KaudetStyle">

<h2 class="kausi-otsikko">Valitse kausi</h2>

<button type="button" class="kausi-nappi" id="avaaKausi">
    <span><?= htmlspecialchars($valittu) ?></span>
    <span>↓</span>
</button>

<div class="kausi-overlay" id="kausiOverlay" hidden>
    <div class="kausi-popup" role="dialog" aria-modal="true" aria-labelledby="kausiOtsikko">
        <div class="kausi-popup-header">
            <span id="kausiOtsikko">Valitse kausi</span>
            <button type="button" id="suljeKausi">Sulje</button>
        </div>
        <div class="kausi-popup-lista">
            <?php foreach ($kaudet as $kausi): ?>
               <a class="kausi-valinta <?= $kausi === $valittu ? 'valittu' : '' ?>"
                    href="?<?= http_build_query(['kausi' => $kausi, 'paiva' => $paiva]) ?>">
                    <?= htmlspecialchars($kausi) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

</div> <!-- Kaudet Style --> 


<div id="PaivatStyle">

    <h2>PELIPÄIVÄT</h2>

        <div class="paiva-napit">
            <a class="paiva-nappi <?= $paiva === 'Kaikki' ? 'aktiivinen' : '' ?>"
                href="?<?= http_build_query(['kausi' => $valittu, 'paiva' => 'Kaikki']) ?>">Kaikki</a>

            <?php foreach ($paivaValinnat as $nimi => $nro): ?>
                <a class="paiva-nappi <?= $paiva === $nimi ? 'aktiivinen' : '' ?>"
                    href="?<?= http_build_query(['kausi' => $valittu, 'paiva' => $nimi]) ?>">
                        <?= $nimi ?>
                </a>
            <?php endforeach; ?>
        </div>
</div>

</div> <!-- TilastotMain -->

<div class="tilastot-sisalto">
    <section>
        <h2>Otteluhistoria</h2>
        <p class="alaotsikko">Viimeisimmät pelipäivät</p>

        <div class="ottelu-kortti">
<table class="ottelut">
    <thead>
        <tr>
            <th>Päivämäärä</th>
            <th>Erävoitot</th>
            <th>Voittaja</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pelit as $peli):
            $aika = strtotime($peli['Paivamaara']);
            $p = (int)$peli['PunainenMaalit'];
            $m = (int)$peli['MustaMaalit'];

            if ($p > $m)      { $voittaja = 'Punainen'; $luokka = 'punainen'; }
            elseif ($m > $p)  { $voittaja = 'Musta';    $luokka = 'musta'; }
            else              { $voittaja = 'Tasapeli'; $luokka = 'tasapeli'; }
        ?>
            <tr>
                <td>
                    <strong><?= date('d.m.Y', $aika) ?></strong><br>
                    <small><?= $viikonpaivat[(int)date('w', $aika)] ?></small>
                </td>
                <td class="tulos"><?= $p ?> – <?= $m ?></td>
                <td class="voittaja <?= $luokka ?>"><?= $voittaja ?></td>
            </tr>
        <?php endforeach; ?>

        <?php if (empty($pelit)): ?>
            <tr><td colspan="3">Ei pelipäiviä tällä kaudella.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
        </div>
    </section>

    <!-- Pelaajatilastot goes here later -->
</div>


<script src="../js/script.js">

</script>


    </main>
</div>
</body>
</html>