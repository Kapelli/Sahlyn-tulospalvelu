<?php

if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
$settingsDb = require __DIR__ . '/../config/db.php';

   $players = $settingsDb->query('SELECT id, nimi FROM pelaajat ORDER BY id')->fetch_all(MYSQLI_ASSOC);
 

?>