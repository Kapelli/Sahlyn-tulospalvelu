<?php
include '../config/db.php';
?>
<!DOCTYPE html>
<html lang="fi">
<link rel="stylesheet" href="../css/pelitila.css">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelitila</title>
</head>

<body>
    <?php
    include "../components/navbar.php"; ?>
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
                <p class="PunainenJoukkueOtsikko">PUNAISET</p>
                <div class="PunainenPelaajaPisteet">
                    <p>PELAAJA</p>
                    <p>Maalit</p>
                </div> <!-- PunainenPelaajaPisteet loppuu -->
            </div>

            <div class="MustaJoukkue">
                <p class="MustaJoukkueOtsikko">MUSTAT</p>
                <div class="MustaPelaajaPisteet">
                    <p>PELAAJA</p>
                    <p>Maalit</p>
                </div> <!-- MustaPelaajaPisteet loppuu -->
            </div>

        </div> <!-- Pisteiden jako loppuu -->

    </main>
</body>

</html>