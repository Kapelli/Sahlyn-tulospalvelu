<?php

require_once __DIR__ . "/Evaste/session.php";
// Tarkistaa, että käyttäjä on kirjautunut sisään ja että hänen roolinsa on joko "pelaaja" tai "admin".
// Jos käyttäjä ei ole kirjautunut sisään tai hänen roolinsa ei ole sallittu, ohjataan hänet takaisin kirjautumissivulle.
if(!isset($_SESSION["rooli"]) || !is_string($_SESSION["rooli"])) {
    header("Location: login.php");
    exit;
}

$rooli = $_SESSION["rooli"];

$permissions = [
    "admin" => ["tilastot", "pelitila", "pelaajat", "asetukset"],
    "pelaaja" => ["tilastot"],
];

// Lisää uusi sivutiedosto sivustot-kansioon ja rekisteröi se tähän taulukkoon.
$routes = [
    'tilastot' => __DIR__ . '/sivustot/Tilastot.php',
    'pelitila' => __DIR__ . '/sivustot/Pelitila.php',
    'pelaajat' => __DIR__ . '/sivustot/pelaajat.php',
    'asetukset' => __DIR__ . '/sivustot/Asetukset.php',
];

// Pelaajat on väliaikainen etusivu.
$page = $_GET['page'] ?? 'tilastot';

if (!is_string($page) || !isset($routes[$page])) {
    http_response_code(404);
    exit('Sivua ei löytynyt.');
}

if (!isset($permissions[$rooli]) ||
    !in_array($page, $permissions[$rooli], true)) {
    http_response_code(403);
    exit('Pääsy estetty.');
}

$assetBasePath = '';
require $routes[$page];