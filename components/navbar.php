<link rel="stylesheet" href="../css/navbar.css">

<?php
$nykyinen = strtolower(basename($_SERVER['PHP_SELF']));

?>

<div id="navbar">

    <h1> SALIBANDY </h1>

        <div id="NavButtons">
            <a class="nav-nappi <?= $nykyinen === 'tilastot.php' ? 'aktiivinen' : '' ?>" data-href="../sivustot/Tilastot.php"><span> Tilastot </span></a><br>
            <a class="nav-nappi <?= $nykyinen === 'pelitila.php' ? 'aktiivinen' : '' ?>" data-href="../sivustot/Pelitila.php"><span> Pelitila </span></a><br>
            <a class="nav-nappi <?= $nykyinen === 'pelaajat.php' ? 'aktiivinen' : '' ?>" data-href="../sivustot/Pelaajat.php"><span> Pelaajat </span></a><br>
            <a class="nav-nappi <?= $nykyinen === 'asetukset.php' ? 'aktiivinen' : '' ?>" data-href="../sivustot/Asetukset.php"><span> Asetukset </span></a><br>
        </div>

    <div id="NavLogout">
        <button id="Uloskirjautuminen">Kirjaudu ulos</button>
    </div>
</div>





<script src="../js/Navbar.js">

</script>