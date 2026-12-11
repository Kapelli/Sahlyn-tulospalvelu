<?php

require_once __DIR__ . "/../Evaste/session.php";

// Tarkistaa, että käyttäjä on kirjautunut sisään ja että hänen roolinsa on joko "pelaaja" tai "admin".
//Jos käyttäjä ei ole kirjautunut sisään tai hänen roolinsa ei ole sallittu, ohjataan hänet takaisin kirjautumissivulle.
if (!in_array($_SESSION["rooli"] ?? "", ["pelaaja", "admin"], true)) {
    header("Location: ../login.php");
    exit;
}