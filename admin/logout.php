<?php
session_start();
// Hapus semua session variabel
$_SESSION = [];
session_unset();
session_destroy();

// Redirect kembali ke form login
header("Location: login.php");
exit;
?>