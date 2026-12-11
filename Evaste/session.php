<?php
// Strict_mode estää palvelinta hyväksymästä käyttäjän. lähettämää alustamatonta istuntotunnusta.
// Tämä vähentää session fixation -hyökkäysten riskiä.
// Use_only_cookies tarkoittaa, että istuntotunnus välitetään ainoastaan evästeen kautta eikä URL-parametrina.
// Trans_sid estää istuntotunnuksen lisäämisen URL-parametrina, mikä vähentää session fixation -hyökkäysten riskiä.
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_trans_sid', '0');

// lifetime = 0 tarkoittaa, että istunto on evästekohtainen.
// path = '/' tarkoittaa, että eväste on käytettävissä koko verkkosivustolla.
// secure = true tarkoittaa, että eväste lähetetään vain HTTPS-yhteyden kautta.
// httponly = true estää JavaScriptiä lukemasta istunnon evästettä document.cookie-rajapinnan kautta.
// samesite = 'Lax' rajoittaa evästeen lähettämistä sivustojen välisissä pyynnöissä, mutta sallii sen 
// yleensä tavallisen linkin kautta sivustolle siirryttäessä.
// Tämä vähentää CSRF-hyökkäysten riskiä.

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty( $_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);

// Määrittää HTTP-tietoturvaotsakkeet. CSP rajoittaa, mitä resursseja sivusto voi ladata.
// X-content-type options estää selainta arvaamasta sisältötyyppiä, mikä vähentää XSS-hyökkäysten riskiä.
// X-frame-options estää sivuston upottamisen iframeen.
// Referrer-policy määrittää, milloin selaimen tulee lähettää referer-otsake. Strict-origin-when-cross-origin tarkoittaa, että referer lähetetään vain, kun siirrytään samalle alkuperälle, mutta ei lähetetä, kun siirrytään eri alkuperälle.
// Permissions-policy rajoittaa, mitä selaimen ominaisuuksia sivusto voi käyttää, kuten kameraa, mikrofonia ja sijaintia.
if (!headers_sent()) {
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'; form-action 'self'; base-uri 'self'; frame-ancestors 'none'; object-src 'none'");
    header("X-Content-Type-Options: nosniff");
    header("X-Frame-Options: DENY");
    header("Referrer-Policy: strict-origin-when-cross-origin");
    header("Permissions-Policy: camera=(), microphone=(), geolocation=()");
}

// Aloittaa istunnon
session_start();

function csrfToken(string $name): string
{
    $sessionName = 'csrf_' . $name;
    $_SESSION[$sessionName] ??= bin2hex(random_bytes(32));
    return $_SESSION[$sessionName];
}

function csrfIsValid(string $name, mixed $token): bool
{
    $sessionName = 'csrf_' . $name;
    return is_string($token)
        && isset($_SESSION[$sessionName])
        && is_string($_SESSION[$sessionName])
        && hash_equals($_SESSION[$sessionName], $token);
}