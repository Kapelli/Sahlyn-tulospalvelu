<link rel="stylesheet" href="../css/navbar.css">

<?php
$nykyinen = strtolower(basename($_SERVER['PHP_SELF']));
?>

<div id="navbar">

    <h1> SALIBANDY </h1>

        <div id="NavButtons">
            <button class="nav-nappi <?= $nykyinen === 'tilastot.php' ? 'aktiivinen' : '' ?>" data-href="../sivustot/tilastot.php" data-otsikko="Tilastot"><span> Tilastot </span></button><br>
            <button class="nav-nappi <?= $nykyinen === 'pelitila.php' ? 'aktiivinen' : '' ?>" data-href="../sivustot/Pelitila.php" data-otsikko="Pelitila"><span> Pelitila </span></button><br>
            <button class="nav-nappi <?= $nykyinen === 'pelaajat.php' ? 'aktiivinen' : '' ?>" data-href="../sivustot/Pelaajat.php" data-otsikko="Pelaajat"><span> Pelaajat </span></button><br>
            <button class="nav-nappi <?= $nykyinen === 'asetukset.php' ? 'aktiivinen' : '' ?>" data-href="../sivustot/Asetukset.php" data-otsikko="Asetukset"><span> Asetukset </span></button><br>
        </div>

    <div id="NavLogout">
        <button id="Uloskirjautuminen">Kirjaudu ulos</button>
    </div>
</div>





<script src="../js/Navbar.js">

</script>