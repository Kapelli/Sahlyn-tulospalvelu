<?php

$host = "localhost";
$dbname = "sahlyn_tulospalvelu";
$username = "root";
$password = "";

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