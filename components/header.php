<?php
// Sivun otsikko haetaan tiedostonimestä, joten osoitteessa ei tarvita ?otsikko=...
$otsikot = [
    'tilastot.php'  => 'Tilastot',
    'pelitila.php'  => 'Pelitila',
    'pelaajat.php'  => 'Pelaajat',
    'asetukset.php' => 'Asetukset',
];

$nykyinenSivu = isset($page) ? $page . '.php' : strtolower(basename($_SERVER['SCRIPT_NAME']));
$sivunOtsikko = $otsikot[$nykyinenSivu] ?? 'Salibandy';
?>

<header class="site-header">
    <div class="site-header__leading">
        <button class="site-header__menu" type="button" aria-label="Päävalikko" aria-controls="navbar" aria-expanded="false"></button>
        <h1 class="site-header__title" id="NavOtsikko"><?= htmlspecialchars($sivunOtsikko, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
    </div>
    <span class="site-header__brand">SALIBANDY</span>
</header>
