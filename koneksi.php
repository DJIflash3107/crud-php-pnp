<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "db_pemrograman_web_11okt";

$connection = mysqli_connect($hostname, $username, $password, $database);

if (!$connection) {
    echo "Koneksi error: " . mysqli_connect_error();
    exit;
}