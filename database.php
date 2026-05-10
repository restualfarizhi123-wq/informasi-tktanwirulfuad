<?php
// Konfigurasi Database Pusat
$host = "localhost"; // Biasanya tetap localhost di hosting
$user = "root";      // Ganti dengan username database hosting Anda nanti
$pass = "";          // Ganti dengan password database hosting Anda nanti
$db   = "db_tanwirul_fuad"; 

$conn = mysqli_connect($host, $user, $pass, $db);
$koneksi = $conn; // Alias untuk mendukung kode lama yang menggunakan $koneksi

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>