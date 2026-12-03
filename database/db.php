<?php

$config = require __DIR__ . "/../config/config.php";

$host = $config["db_host"];
$dbname = $config["db_name"];
$username = $config["db_user"];
$password = $config["db_password"];

try {
    $conn = new mysqli(
        $host,
        $username,
        $password,
        $dbname
    );

    $conn->set_charset("utf8mb4");

    /*echo "Tietokantayhteys onnistui!";*/

} catch (mysqli_sql_exception $e) {
    exit("Tietokantayhteys epäonnistui.");
}