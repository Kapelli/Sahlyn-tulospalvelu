<?php

require_once __DIR__ . "/auth.php";

// Tarkistaa, että käyttäjä on kirjautunut sisään ja hänen roolinsa on databasessa määritelty admin-rooliin.
if (($_SESSION["rooli"] ?? "") !== "admin") {
    http_response_code(403);
    exit("Ei käyttöoikeutta");
}
?>