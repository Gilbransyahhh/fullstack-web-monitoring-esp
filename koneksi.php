<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sensor_tanah";

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set timezone MySQL per koneksi ke WITA (+08:00)
$conn->query("SET time_zone = '+08:00'");

// Set timezone PHP ke Asia/Makassar (WITA)
date_default_timezone_set('Asia/Makassar');
?>
