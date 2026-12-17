<?php
$navbarBasePath = htmlspecialchars($assetBasePath ?? '../', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

/* ==========================================================
   Tietokantayhteys
   ========================================================== */

$mysqli = require __DIR__ . '/../database/db.php';
require_once __DIR__ . "/../Evaste/session.php";

// Estää pääsyn sivulle, jos käyttäjä ei ole admin- tai pelaaja-roolissa. Jos käyttäjä ei ole admin tai pelaaja, palautetaan 403 -virhekoodi ja lopetetaan suoritus.
if (!in_array($_SESSION["rooli"] ?? "", ["admin", "pelaaja"], true)) {
    http_response_code(403);
    exit("Pääsy estetty.");
}

/* ==========================================================
   Kausivalinta (taulu: kaudet)
   ========================================================== */

// Haetaan kaikki kaudet ponnahdusvalikkoa varten (kausi = kalenterivuosi, uusin ensin)
$result = $mysqli->query("SELECT DISTINCT kausi FROM kaudet ORDER BY kausi DESC");
$kaudet = array_column($result->fetch_all(MYSQLI_NUM), 0);

// Oletuskausi: kuluva vuosi, jos se löytyy kausista, muuten uusin
$oletus  = in_array((string) date('Y'), $kaudet, true) ? (string) date('Y') : ($kaudet[0] ?? '');
$valittu = $_GET['kausi'] ?? $oletus;

// Hyväksytään vain kausi, joka oikeasti löytyy tietokannasta
if (!in_array($valittu, $kaudet, true)) {
    $valittu = $kaudet[0] ?? '';
}

// Kausi numerona SQL-hakuja varten
$kausiNro = (int) $valittu;


/* ==========================================================
   Viikonpäiväsuodatin (pelipäivät asetuksista)
   ========================================================== */

// Kaikki viikonpäivät: numero (1 = maanantai ... 7 = sunnuntai) => painikkeen teksti
$kaikkiPaivat = [1 => 'Ma', 2 => 'Ti', 3 => 'Ke', 4 => 'To', 5 => 'Pe', 6 => 'La', 7 => 'Su'];

// Viikonpäivien nimet samalla numeroinnilla (näytetään päivämäärän alla taulukossa)
$viikonpaivat = [
    1 => 'Maanantai',
    2 => 'Tiistai',
    3 => 'Keskiviikko',
    4 => 'Torstai',
    5 => 'Perjantai',
    6 => 'Lauantai',
    7 => 'Sunnuntai',
];

// Pelipäivät haetaan asetuksista (peliasetukset.pelipaivat_lista), esimerkiksi "2,4,5" (ti, to, pe)
$rivi  = $mysqli->query("SELECT pelipaivat_lista FROM peliasetukset WHERE id = 1")->fetch_assoc();
$lista = $rivi['pelipaivat_lista'] ?? '2,4,5';

// Painikkeen teksti => päivän numero, vain asetuksissa valitut päivät
$paivaValinnat = [];
foreach (explode(',', $lista) as $numero) {
    $numero = (int) trim($numero);

    if (isset($kaikkiPaivat[$numero])) {
        $paivaValinnat[$kaikkiPaivat[$numero]] = $numero;
    }
}
asort($paivaValinnat);   // järjestetään päivän numeron mukaan (ti, to, pe)

// Valittu päivä tulee osoitteesta, muuten näytetään kaikki
$paiva = $_GET['paiva'] ?? 'Kaikki';

// Hyväksytään vain tunnettu arvo, jottei osoitteeseen voi laittaa mitä tahansa
if ($paiva !== 'Kaikki' && !isset($paivaValinnat[$paiva])) {
    $paiva = 'Kaikki';
}


/* ==========================================================
   Tiimit (taulu: tiimit)
   ========================================================== */

// Tiimit id-järjestyksessä: ensimmäinen on tuloksessa vasemmalla (Punaiset), toinen oikealla (Mustat)
$tiimit = $mysqli->query("SELECT id, nimi FROM tiimit ORDER BY id")->fetch_all(MYSQLI_ASSOC);

$tiimiA = $tiimit[0] ?? ['id' => 0, 'nimi' => ''];
$tiimiB = $tiimit[1] ?? ['id' => 0, 'nimi' => ''];

// Id:t kokonaislukuina, koska ne lisätään suoraan SQL-lauseeseen
$tiimiAId = (int) $tiimiA['id'];
$tiimiBId = (int) $tiimiB['id'];


/* ==========================================================
   Otteluhistoria (taulut: peli, erat, maalit, peli_tiimi)
   ========================================================== */

/*
 * Jokaisen erän voittaja on tiimi, joka teki erässä enemmän maaleja.
 * Pelin tulos (erävoitot) on kummankin tiimin voittamien erien määrä.
 * Sisäkysely laskee tiimien maalit erä kerrallaan, ulkokysely laskee erävoitot pelille.
 */
// Vain päättyneet pelit (status 2 tai suurempi)
$sql = <<<SQL
    SELECT p.id,
           p.paivamaara,
           SUM(era.a_maalit > era.b_maalit) AS a_erat,
           SUM(era.b_maalit > era.a_maalit) AS b_erat,
           SUM(era.a_maalit) AS a_maalit,
           SUM(era.b_maalit) AS b_maalit
    FROM peli p
    JOIN kaudet k ON k.id = p.kausi_id
    JOIN (
        SELECT e.id AS era_id,
               e.peli_id,
               COALESCE(SUM(pt.tiimit_id = {$tiimiAId}), 0) AS a_maalit,
               COALESCE(SUM(pt.tiimit_id = {$tiimiBId}), 0) AS b_maalit
        FROM erat e
        LEFT JOIN maalit m      ON m.erat_id = e.id
        LEFT JOIN peli_tiimi pt ON pt.id = m.peli_tiimi_id
        GROUP BY e.id, e.peli_id
    ) era ON era.peli_id = p.id
    WHERE YEAR(p.paivamaara) = ?
      AND p.status >= 2
    SQL;

$tyypit     = "i";
$parametrit = [$kausiNro];

// Jos jokin viikonpäivä on valittu, lisätään suodatus siihen.
// WEEKDAY() alkaa nollasta (0 = maanantai), asetusten numerointi ykkösestä, joten lisätään 1.
if ($paiva !== 'Kaikki') {
    $sql         .= " AND WEEKDAY(p.paivamaara) + 1 = ?";
    $tyypit      .= "i";
    $parametrit[] = $paivaValinnat[$paiva];
}

$sql .= " GROUP BY p.id, p.paivamaara ORDER BY p.paivamaara DESC";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param($tyypit, ...$parametrit);
$stmt->execute();
$pelit = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);


// Päättelee voittajan nimen ja CSS-luokan erävoittojen perusteella
function selvitaVoittaja(int $eratA, int $eratB, string $nimiA, string $nimiB): array
{
    if ($eratA > $eratB) {
        return [$nimiA, 'punainen'];
    }

    if ($eratB > $eratA) {
        return [$nimiB, 'musta'];
    }

    return ['Tasapeli', 'tasapeli'];
}

$joukkueTilastot = [
    $tiimiAId => ['nimi' => $tiimiA['nimi'], 'maalit' => 0, 'voitot' => 0, 'luokka' => 'punainen'],
    $tiimiBId => ['nimi' => $tiimiB['nimi'], 'maalit' => 0, 'voitot' => 0, 'luokka' => 'musta'],
];

// Summat kertyvät jo valitun kauden ja pelipäivän mukaan suodatetuista päättyneistä peleistä.
foreach ($pelit as $peli) {
    $maalitA = (int) $peli['a_maalit'];
    $maalitB = (int) $peli['b_maalit'];
    $eratA = (int) $peli['a_erat'];
    $eratB = (int) $peli['b_erat'];

    $joukkueTilastot[$tiimiAId]['maalit'] += $maalitA;
    $joukkueTilastot[$tiimiBId]['maalit'] += $maalitB;

    // Otteluvoitto kirjataan useamman erän voittaneelle joukkueelle; tasapeli ei kasvata voittoja.
    if ($eratA > $eratB) {
        $joukkueTilastot[$tiimiAId]['voitot']++;
    } elseif ($eratB > $eratA) {
        $joukkueTilastot[$tiimiBId]['voitot']++;
    }
}


/* ==========================================================
   Pelaajatilastot (taulut: maalit, peli_tiimi, pelaajat, peli)
   ========================================================== */

// Valitun kauden eniten maaleja tehneet pelaajat (tasatilanteessa aakkosjärjestys)
$stmt = $mysqli->prepare(
    "SELECT IF(pl.anonymisoitu = 1, 'Anonyymi pelaaja', pl.nimi) AS nimi, COUNT(m.id) AS maaleja
     FROM maalit m
     JOIN peli_tiimi pt ON pt.id = m.peli_tiimi_id
     JOIN pelaajat pl   ON pl.id = pt.pelaajat_id
     JOIN peli p        ON p.id = pt.peli_id
     JOIN kaudet k      ON k.id = p.kausi_id
     WHERE YEAR(p.paivamaara) = ?
       AND p.status >= 2
     GROUP BY pl.id, pl.nimi
     ORDER BY maaleja DESC, pl.nimi ASC"
);
$stmt->bind_param("i", $kausiNro);
$stmt->execute();
$pelaajat = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="fi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Salibandy - Tilastot</title>

    <link rel="stylesheet" href="<?= $navbarBasePath ?>css/header.css">
    <link rel="stylesheet" href="<?= $navbarBasePath ?>css/page-layout.css">
    <link rel="stylesheet" href="<?= $navbarBasePath ?>css/asetukset.css">
    <link rel="stylesheet" href="<?= $navbarBasePath ?>css/Tilastot.css">
    <link rel="icon" type="image/x-icon" href="<?= $navbarBasePath ?>assets/favicon/favicon.ico">
</head>

<body>

    <div class="app-shell">

        <?php include __DIR__ . '/../components/header.php'; ?>
        <?php include __DIR__ . '/../components/navbar.php'; ?>

        <main>

            <!-- Yläkortti: kausivalinta ja pelipäivät -->
            <div id="TilastotMain">

                <!-- Kausivalinta -->
                <div id="KaudetStyle">

                    <h2 class="kausi-otsikko">Valitse kausi</h2>

                    <!-- Painike, joka avaa kausivalikon -->
                    <button type="button" class="kausi-nappi" id="avaaKausi">
                        <span><?= htmlspecialchars($valittu) ?></span>
                        <span class="kausi-nappi__chevron" aria-hidden="true"></span>
                    </button>

                    <!-- Kausivalikon ponnahdusikkuna (piilossa, kunnes avataan) -->
                    <dialog class="kausi-popup" id="kausiOverlay" aria-labelledby="kausiOtsikko">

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

                    </dialog>

                </div><!-- /KaudetStyle -->


                <!-- Viikonpäiväsuodatin: vain asetuksissa valitut pelipäivät -->
                <div id="PaivatStyle">

                    <h2>Pelipäivät</h2>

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


            <!-- Sisältöalue: otteluhistoria ja joukkue-/pelaajatilastot -->
            <div class="tilastot-sisalto">

                <!-- Joukkueiden kokonaistilastot valitun kauden ja pelipäivän mukaan -->
                <section class="joukkue-tilastot">
                    <h2>Joukkueiden tilastot</h2>
                    <p class="joukkue-tilastot__description">Maalit ja otteluvoitot valituissa otteluissa</p>

                    <div class="joukkue-kortit">
                        <?php foreach ($joukkueTilastot as $joukkue): ?>
                            <article class="joukkue-kortti">
                                <h3 class="<?= $joukkue['luokka'] ?>"><?= htmlspecialchars($joukkue['nimi']) ?></h3>
                                <div class="joukkue-mittarit">
                                    <div>
                                        <span>Maalit</span>
                                        <strong><?= $joukkue['maalit'] ?></strong>
                                    </div>
                                    <div>
                                        <span>Otteluvoitot</span>
                                        <strong><?= $joukkue['voitot'] ?></strong>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- Otteluhistoria -->
                <section class="ottelu-historia">
                    <h2>Otteluhistoria</h2>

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
                                    $aika  = strtotime($peli['paivamaara']);
                                    $eratA = (int) $peli['a_erat'];
                                    $eratB = (int) $peli['b_erat'];

                                    [$voittaja, $luokka] = selvitaVoittaja($eratA, $eratB, $tiimiA['nimi'], $tiimiB['nimi']);
                                ?>
                                    <tr data-js-match-details data-match-id="<?= (int) $peli['id'] ?>">
                                        <!-- Päivämäärä ja viikonpäivän nimi (date('N'): 1 = maanantai ... 7 = sunnuntai) -->
                                        <td>
                                            <button class="match-details-trigger" type="button" aria-haspopup="dialog">
                                                <span><?= date('d.m.Y', $aika) ?></span>
                                                <small><?= $viikonpaivat[(int) date('N', $aika)] ?></small>
                                            </button>
                                        </td>

                                        <!-- Erävoitot: ensimmäisen tiimin erät – toisen tiimin erät -->
                                        <td class="tulos"><?= $eratA ?> – <?= $eratB ?></td>

                                        <!-- Voittaja väritettynä (nimi tiimit-taulusta) -->
                                        <td class="voittaja <?= $luokka ?>"><?= htmlspecialchars($voittaja) ?></td>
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

                    <?php
                    // Ponnahdusikkuna (ottelun lisätietoja)
                    $dialogId = 'match-details-dialog';
                    $dialogTitle = 'Ottelun lisätiedot';
                    $dialogCloseLabel = 'Sulje';
                    $dialogContent = '<div class="settings__dialog-body">Ladataan...</div>';

                    require __DIR__ . '/../components/dialog.php';
                    ?>

                    <template id="matchDetailsTemplate" data-url="<?= $navbarBasePath ?>components/match_details.php">

                        <!-- FIXME: add class -->
                        <h2 data-js-match-header>Maalitilasto <span data-js-match-date></span></h2>

                        <div class="paiva-napit" data-js-match-filter></div>


                        <table class="ottelut">
                            <thead>
                                <tr>
                                    <th>Pelaaja</th>
                                    <th>Maalit</th>
                                    <th>Joukkue</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </template>

                </section>


                <!-- Pelaajatilastot -->
                <section class="pelaaja-tilastot">
                    <h2>Pelaajatilastot</h2>

                    <div class="ottelu-kortti pelaaja-tilastot-kortti">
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
                                            <div class="pelaaja-nimi-rivi">
                                                <span class="sija"><?= $i + 1 ?></span>
                                                <span class="nimi"><?= htmlspecialchars($pelaaja['nimi']) ?></span>
                                            </div>
                                        </td>

                                        <!-- Maalien määrä -->
                                        <td class="maalit"><?= (int) $pelaaja['maaleja'] ?></td>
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
<script src="<?= $navbarBasePath ?>js/script.js"></script>

<!-- moi -->

</body>
</html>
