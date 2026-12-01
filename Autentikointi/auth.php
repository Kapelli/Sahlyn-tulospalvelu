<?php

require_once __DIR__ . "/../Eväste/session.php";

if (!in_array($_SESSION["rooli"] ?? "", ["pelaaja", "admin"], true)) {

    header("Location: login.php");
    exit;
}