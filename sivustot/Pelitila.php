<?php
$pageTitle = 'Pelitila';
$mysqli = require __DIR__ . '/../config/db.php';

?>
<!DOCTYPE html>
<html lang="fi">
<link rel="stylesheet" href="../css/header.css">
<link rel="stylesheet" href="../css/page-layout.css">
<link rel="stylesheet" href="../css/asetukset.css">
<link rel="stylesheet" href="../css/pelitila.css">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelitila</title>
</head>

<body>
    <?php include __DIR__ . '/../components/navbar.php'; ?>
    <?php include __DIR__ . '/../components/header.php'; ?>
    <main>
        <div class="pelitaulu">
            <div class="eranumero">
                <p>ERÄ 1</p>
            </div><!-- Eränumero loppuu -->

            <div class="pistetaulu">
                <p class="pistetauluPunainen">PUNAISET</p>
                <P class="pistetauluMaalitPunainen">0</P>
                <p class="pistetauluMaalitViiva">-</p>
                <P class="pistetauluMaalitMusta">0</P>
                <P class="pistetauluMusta">MUSTAT</P>
            </div> <!-- pistetaulu loppuu -->

        </div> <!-- Pelitaulu loppuu -->

        <div class="PisteidenJako">
            <div class="PunainenJoukkue">
                <div class="PunainenJoukkueOtsikko">
                    <span>PUNAISET</span>
                    <button class="JoukkueOtsikkoNappi" type="button"
                        aria-label="Punaisten joukkueen toiminto">↺</button>
                </div>
                <div class="PunainenPelaajaPisteet">
                    <p>PELAAJA</p>
                    <p>Maalit</p>
                </div> <!-- PunainenPelaajaPisteet loppuu -->
                <div class="PunainenPelaaja">
                    <p class="PelaajaNumero">1</p>
                    <p class="PelaajaTeksti">Pelaaja 1</p>
                    <p class="PelaajanPisteet" data-round-goals="0">0</p>
                    <button class="MaalinButton" type="button" onclick="muutaMaaleja(this, -1)">
                        <p>-1</p>
                    </button>
                    <button class="MaalinButton" type="button" onclick="muutaMaaleja(this, 1)">
                        <p>+1</p>
                    </button>
                </div>

            </div>

            <div class="MustaJoukkue">
                <div class="MustaJoukkueOtsikko">
                    <span>MUSTAT</span>
                    <button class="JoukkueOtsikkoNappi" type="button" aria-label="Mustien joukkueen toiminto">↺</button>
                </div>
                <div class="MustaPelaajaPisteet">
                    <p>PELAAJA</p>
                    <p>Maalit</p>
                </div> <!-- MustaPelaajaPisteet loppuu -->
                <div class="MustaPelaaja">
                    <p class="PelaajaNumero">1</p>
                    <p class="PelaajaTeksti">Pelaaja 1</p>
                    <p class="PelaajanPisteet" data-round-goals="0">0</p>
                    <button class="MaalinButton" type="button" onclick="muutaMaaleja(this, -1)">
                        <p>-1</p>
                    </button>
                    <button class="MaalinButton" type="button" onclick="muutaMaaleja(this, 1)">
                        <p>+1</p>
                    </button>
                </div>
            </div>

        </div> <!-- Pisteiden jako loppuu -->

        <!-- Lopetusnappi -->
        <div class="LopetusNappiDiv">
            <button class="lopetusnappi">
                <p>Lopeta</p>
            </button>
        </div>
    </main>
    <script src="../js/pelitila.js" defer></script>
</body>

</html>