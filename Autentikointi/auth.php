<?php

require_once __DIR__ . "/../Evaste/session.php";

if (!in_array($_SESSION["rooli"] ?? "", ["pelaaja", "admin"], true)) {
    header("Location: ../login.php");
    exit;
}