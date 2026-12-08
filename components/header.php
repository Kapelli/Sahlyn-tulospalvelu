<?php
// Sivun otsikko haetaan tiedostonimestä, joten osoitteessa ei tarvita ?otsikko=...
$otsikot = [
    'tilastot.php'  => 'Tilastot',
    'pelitila.php'  => 'Pelitila',
    'pelaajat.php'  => 'Pelaajat',
    'asetukset.php' => 'Asetukset',
];

$nykyinenSivu = strtolower(basename($_SERVER['PHP_SELF']));
$sivunOtsikko = $otsikot[$nykyinenSivu] ?? 'Salibandy';
?>

<header class="site-header">
    <h1 class="site-header__title" id="NavOtsikko"><?= htmlspecialchars($sivunOtsikko, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
    <span class="site-header__brand">SALIBANDY</span>
</header>
