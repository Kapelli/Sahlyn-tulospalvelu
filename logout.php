<?php
require_once __DIR__ . "/Evaste/session.php";
// HTTP_response_code(405) tarkoittaa, että pyyntömenetelmä ei ole sallittu. header("Allow: POST") kertoo, että sallittu pyyntömenetelmä on POST.
// Tätä käytetään varmistamaan, että uloskirjautuminen tapahtuu vain POST-pyynnöllä, mikä on turvallisempaa kuin GET-pyyntö.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("Uloskirjautuminen vaatii POST-pyynnön.");
}
// csrfIsValid tarkistaa, onko CSRF-tunniste (token) voimassa. Jos tunniste ei ole voimassa, palautetaan 403 -virhekoodi ja lopetetaan suoritus ja näytetään virheilmoitus.
if (!csrfIsValid("logout", $_POST["token"] ?? null)) {
    http_response_code(403);
    exit("Toiminto ei ole sallittu.");
}

$_SESSION = [];
// Tuhoaa kaikki istuntotiedot ja poistaa istuntotunnuksen evästeen. HUOM! EI KOSKE VÄLILEHTIÄ!
// session_get_cookie_params() palauttaa istuntotunnuksen evästeen asetukset, kuten polun, domainin, secure- ja httponly-lippujen arvot.
// setcookie() asettaa evästeen, jonka nimi on istuntotunnuksen nimi, arvoksi tyhjän merkkijonon ja vanhentaa sen välittömästi. Tämä poistaa evästeen selaimesta.
// Expires-arvoksi asetetaan menneisyyden aikaleima, jolloin selain poistaa evästeen välittömästi.
// Domain ja path täytyy asettaa samaksi kuin alkuperäinen eväste, jotta selain tietää, minkä evästeen poistaa.
// Secure ja httponly asetetaan samaksi kuin alkuperäinen eväste, jotta selain käsittelee evästettä oikein.
// Samesite-asetus määrittää, miten eväste käyttäytyy jos pyyntö tulee toisesta sivustosta. Tällä varmistetaan, että kolmannen osapuolen sivustot eivät voi käyttää evästettä väärin.
$params = session_get_cookie_params();
if (ini_get("session.use_cookies")) {
    setcookie(session_name(), "", [
        "expires" => time() - 42000,
        "path" => $params["path"],
        "domain" => $params["domain"],
        "secure" => $params["secure"],
        "httponly" => $params["httponly"],
        "samesite" => $params["samesite"]
    ]);
}

// Tuhoaa istunnon palvelimella ja poistaa kaikki istuntotiedot.
session_destroy();

// Ohjaa käyttäjän takaisin kirjautumissivulle, kun uloskirjautuminen on suoritettu onnistuneesti.
header("Location: login.php");
exit;