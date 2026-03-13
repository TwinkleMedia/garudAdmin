<?php

// $host = "localhost";
// $user = "root";
// $password = "";
// $database = "garudadmin";


$host = "localhost";
$user = "u694280384_garudadminDB";
$password = "KlokTech@2026";
$database = "u694280384_garudadminDB";


$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>