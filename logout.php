<!-- Tämä tiedosto käsittelee evästeen tuhoamisen -->
<?php
$_SESSION = [];

// Hakee olemassa olevat evästeet. Time 3600 on yksi tunti, joten eväste vanhenee ja tuhoutuu tunnin kuluttua ja estää istunnon uudelleenkäytön. 
$params = session_get_cookie_params();
setcookie(session_name(), '', [
    "expires" => time() - 3600,
    "path" => $params["path"],
    "domain" => $params["domain"],
    "secure" => $params["secure"],
    "httponly" => $params["httponly"],
    "samesite" => $params["samesite"]
]);

session_destroy();

header("Location: login.php");
exit;