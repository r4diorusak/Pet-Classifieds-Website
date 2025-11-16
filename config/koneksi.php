<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "adopcing";

// Koneksi menggunakan mysqli
$link = new mysqli($server, $username, $password, $database);

// Cek koneksi
if ($link->connect_error) {
    die('Could not connect: ' . $link->connect_error);
}

// Set charset
$link->set_charset("utf8");

?>
