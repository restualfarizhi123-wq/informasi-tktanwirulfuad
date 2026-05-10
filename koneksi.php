<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_tanwirul_fuad"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);
$conn = $koneksi; // Agar file yang memakai $conn tidak error

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>