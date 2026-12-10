<?php
require_once __DIR__ . "/Evaste/session.php";
// HTTP_response_code(405) tarkoittaa, että pyyntömenetelmä ei ole sallittu. header("Allow: POST") kertoo, että sallittu pyyntömenetelmä on POST.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("Uloskirjautuminen vaatii POST-pyynnön.");
}
if (!csrfIsValid("logout", $_POST["token"] ?? null)) {
    http_response_code(403);
    exit("Toiminto ei ole sallittu.");
}

$_SESSION = [];
// Tuhoaa kaikki istuntotiedot ja poistaa istuntotunnuksen evästeen. HUOM! EI KOSKE VÄLILEHTIÄ!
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

session_destroy();

header("Location: login.php");
exit;