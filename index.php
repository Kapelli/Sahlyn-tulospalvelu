<?php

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

$assetBasePath = '';
require $routes[$page];
