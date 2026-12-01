<?php

require_once __DIR__ . "/auth.php";

if (($_SESSION["rooli"] ?? "") !== "admin") {
    http_response_code(403);
    exit("Ei käyttöoikeutta");
}
?>