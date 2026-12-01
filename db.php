<?php

$config = require "c:/wamp64/www/Sahlyn-tulospalvelu/config.php";

$conn = mysqli_connect (
    $config["db_host"],
    $config["db_user"],
    $config["db_pass"],
    $config["db_name"]

);

if (!$conn) {
    die("Yhteys tietokantaan epäonnistui.");
}

mysqli_set_charset($conn, "utf8mb4");
?>