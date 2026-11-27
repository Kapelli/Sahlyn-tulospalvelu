<?php

// Lisää uusi sivutiedosto sivustot-kansioon ja rekisteröi se tähän taulukkoon.
$routes = [
    'pelaajat' => __DIR__ . '/sivustot/pelaajat.php',
    // 'tilastot' => __DIR__ . '/sivustot/tilastot.php',
];

// Pelaajat on väliaikainen etusivu.
$page = $_GET['page'] ?? 'pelaajat';

if (!is_string($page) || !isset($routes[$page])) {
    http_response_code(404);
    exit('Sivua ei löytynyt.');
}

$assetBasePath = '';
require $routes[$page];
