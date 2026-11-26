<!-- Tämä php-tiedosto hallitsee istunnon asetuksia ja varmistaa, että istunto on turvallinen. -->

<!-- Alla olevan koodin parametrit määrittävät istunnon evästeen asetukset, kuten eliniän, polun, turvallisuuden ja HTTP-only-ominaisuuden. -->
<!-- lifetime = 0 tarkoittaa, että istunto päättyy, kun selain suljetaan. -->
<!-- path = '/' tarkoittaa, että eväste on käytettävissä koko verkkosivustolla. -->
<!-- secure = true tarkoittaa, että eväste lähetetään vain HTTPS-yhteyden kautta. -->
<!-- httponly = true tarkoittaa, että eväste on käytettävissä vain palvelinpuolella, eikä sitä voi käyttää JavaScriptin kautta. -->
<!-- samesite = 'Lax' tarkoittaa, että eväste lähetetään vain, kun käyttäjä navigoi sivustolle suoraan, mutta ei kolmannen osapuolen linkkien kautta. -->
<?php
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty( $_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);

// Strict_mode 1 tarkoittaa, että istuntoa ei voi aloittaa uudelleen, jos istunnon tunnus on jo olemassa. Tämä estää istunnon kaappaamisen hyökkäyksiltä.
// Use_only_cookies 1 tarkoittaa, että istuntoa ei voi aloittaa URL-parametrien kautta, vaan vaatii aina evästeen. Tämä myös estää istunnon kaappaamisen hyökkäyksiltä.
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

// Aloittaa istunnon
session_start();