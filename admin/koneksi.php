<?php
// Pastikan session hanya dimulai satu kali di seluruh aplikasi
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_tanwirul_fuad";

$koneksi = mysqli_connect($host, $user, $pass, $db);
// Tambahkan variabel $conn agar kompatibel dengan file yang menggunakan nama tersebut
$conn = $koneksi;

if (!$koneksi) {
    // Pesan error lebih mendetail untuk memudahkan debugging
    die("Koneksi database gagal! Periksa apakah MySQL di XAMPP sudah ON dan database '$db' sudah ada di phpMyAdmin. <br> Error: " . mysqli_connect_error());
}
?>