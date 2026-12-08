<?php

/* ==========================================================
   Tietokantayhteys
   ========================================================== */

$mysqli = require __DIR__ . '/../config/db.php';


/* ==========================================================
   Kausivalinta
   ========================================================== */

// Haetaan kaikki kaudet ponnahdusvalikkoa varten (uusin ensin)
$result = $mysqli->query("SELECT DISTINCT kausi FROM kaudet ORDER BY kausi DESC");
$kaudet = array_column($result->fetch_all(MYSQLI_NUM), 0);

// Valittu kausi tulee osoitteesta, muuten käytetään uusinta
$valittu = $_GET['kausi'] ?? ($kaudet[0] ?? '');

// Hyväksytään vain kausi, joka oikeasti löytyy tietokannasta
if (!in_array($valittu, $kaudet, true)) {
    $valittu = $kaudet[0] ?? '';
}


/* ==========================================================
   Viikonpäiväsuodatin
   ========================================================== */

// Viikonpäivien nimet (PHP:n date('w'): 0 = sunnuntai ... 6 = lauantai)
$viikonpaivat = ['Sunnuntai', 'Maanantai', 'Tiistai', 'Keskiviikko', 'Torstai', 'Perjantai', 'Lauantai'];

// Painikkeen teksti => MySQL:n WEEKDAY()-numero (0 = maanantai ... 6 = sunnuntai)
$paivaValinnat = [
    'Ma' => 0,
    'Ti' => 1,
    'Ke' => 2,
    'To' => 3,
    'Pe' => 4,
    'La' => 5,
    'Su' => 6,
];

// Valittu päivä tulee osoitteesta, muuten näytetään kaikki
$paiva = $_GET['paiva'] ?? 'Kaikki';

// Hyväksytään vain tunnettu arvo, jottei osoitteeseen voi laittaa mitä tahansa
if ($paiva !== 'Kaikki' && !isset($paivaValinnat[$paiva])) {
    $paiva = 'Kaikki';
}



/* ==========================================================
   Otteluhistoria
   ========================================================== */

// Perushaku: valitun kauden pelipäivät
$sql       = "SELECT Paivamaara, PunainenMaalit, MustaMaalit FROM pelipaivat WHERE Kausi = ?";
$tyypit    = "s";
$parametrit = [$valittu];

// Jos jokin viikonpäivä on valittu, lisätään suodatus siihen
if ($paiva !== 'Kaikki') {
    $sql         .= " AND WEEKDAY(Paivamaara) = ?";
    $tyypit      .= "i";
    $parametrit[] = $paivaValinnat[$paiva];
}

$sql .= " ORDER BY Paivamaara DESC";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param($tyypit, ...$parametrit);
$stmt->execute();
$pelit = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);


// Päättelee voittajan nimen ja CSS-luokan maalien perusteella
function selvitaVoittaja(int $punainen, int $musta): array
{
    if ($punainen > $musta) {
        return ['Punainen', 'punainen'];
    }

    if ($musta > $punainen) {
        return ['Musta', 'musta'];
    }

    return ['Tasapeli', 'tasapeli'];
}


/* ==========================================================
   Pelaajatilastot
   ========================================================== */

// Valitun kauden eniten maaleja tehneet pelaajat (tasatilanteessa aakkosjärjestys)
$stmt = $mysqli->prepare(
    "SELECT Pelaaja, Maalit
     FROM pelaajatilastot
     WHERE Kausi = ?
     ORDER BY Maalit DESC, Pelaaja ASC
     LIMIT 5"
);
$stmt->bind_param("s", $valittu);
$stmt->execute();
$pelaajat = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="fi">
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

        <!-- Yläkortti: kausivalinta ja pelipäivät -->
        <div id="TilastotMain">

            <!-- Kausivalinta -->
            <div id="KaudetStyle">

                <h2 class="kausi-otsikko">Valitse kausi</h2>

                <!-- Painike, joka avaa kausivalikon -->
                <button type="button" class="kausi-nappi" id="avaaKausi">
                    <span><?= htmlspecialchars($valittu) ?></span>
                    <span>↓</span>
                </button>

                <!-- Kausivalikon ponnahdusikkuna (piilossa, kunnes avataan) -->
                <div class="kausi-overlay" id="kausiOverlay" hidden>
                    <div class="kausi-popup" role="dialog" aria-modal="true" aria-labelledby="kausiOtsikko">

                        <div class="kausi-popup-header">
                            <span id="kausiOtsikko">Valitse kausi</span>
                            <button type="button" id="suljeKausi">Sulje</button>
                        </div>

                        <!-- Kaudet tietokannasta; valittu päivä säilyy kautta vaihdettaessa -->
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

            </div><!-- /KaudetStyle -->


            <!-- Viikonpäiväsuodatin -->
            <div id="PaivatStyle">

                <h2>PELIPÄIVÄT</h2>

                <div class="paiva-napit">
                    <a class="paiva-nappi <?= $paiva === 'Kaikki' ? 'aktiivinen' : '' ?>"
                       href="?<?= http_build_query(['kausi' => $valittu, 'paiva' => 'Kaikki']) ?>">
                        Kaikki
                    </a>

                    <?php foreach (array_keys($paivaValinnat) as $nimi): ?>
                        <a class="paiva-nappi <?= $paiva === $nimi ? 'aktiivinen' : '' ?>"
                           href="?<?= http_build_query(['kausi' => $valittu, 'paiva' => $nimi]) ?>">
                            <?= $nimi ?>
                        </a>
                    <?php endforeach; ?>
                </div>

            </div><!-- /PaivatStyle -->

        </div><!-- /TilastotMain -->

        

        <!-- Sisältöalue: otteluhistoria (vasen) ja pelaajatilastot (oikea) -->
        <div class="tilastot-sisalto">




            <!-- Otteluhistoria -->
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
                                $aika    = strtotime($peli['Paivamaara']);
                                $punainen = (int) $peli['PunainenMaalit'];
                                $musta    = (int) $peli['MustaMaalit'];

                                [$voittaja, $luokka] = selvitaVoittaja($punainen, $musta);
                            ?>
                                <tr>
                                    <!-- Päivämäärä ja viikonpäivän nimi -->
                                    <td>
                                        <strong><?= date('d.m.Y', $aika) ?></strong><br>
                                        <small><?= $viikonpaivat[(int) date('w', $aika)] ?></small>
                                    </td>

                                    <!-- Erävoitot: punaisen maalit – mustan maalit -->
                                    <td class="tulos"><?= $punainen ?> – <?= $musta ?></td>

                                    <!-- Voittaja väritettynä -->
                                    <td class="voittaja <?= $luokka ?>"><?= $voittaja ?></td>
                                </tr>
                            <?php endforeach; ?>

                            <!-- Ei yhtään pelipäivää valitulla kaudella / päivällä -->
                            <?php if (empty($pelit)): ?>
                                <tr>
                                    <td colspan="3">Ei pelipäiviä tällä kaudella.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>



            <!-- Pelaajatilastot -->
<section>
    <h2>Pelaajatilastot</h2>
    <p class="alaotsikko">Eniten maaleja tällä kaudella</p>

    <div class="ottelu-kortti">
        <table class="pelaajat">
            <thead>
                <tr>
                    <th>Pelaaja</th>
                    <th>Maalit</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($pelaajat as $i => $pelaaja): ?>
                    <tr>
                        <!-- Sijoitus ja pelaajan nimi -->
                        <td>
                            <span class="sija"><?= $i + 1 ?></span>
                            <span class="nimi"><?= htmlspecialchars($pelaaja['Pelaaja']) ?></span>
                        </td>

                        <!-- Maalien määrä -->
                        <td class="maalit"><?= (int) $pelaaja['Maalit'] ?></td>
                    </tr>
                <?php endforeach; ?>

                <!-- Ei tilastoja valitulla kaudella -->
                <?php if (empty($pelaajat)): ?>
                    <tr>
                        <td colspan="2">Ei tilastoja tällä kaudella.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>




        </div><!-- /tilastot-sisalto -->

    </main>

</div><!-- /app-shell -->

<!-- Sivun JavaScript (kausivalikon avaaminen ja sulkeminen) -->
<script src="../js/script.js"></script>

</body>
</html>
