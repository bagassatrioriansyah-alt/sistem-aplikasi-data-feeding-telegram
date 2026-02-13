<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "telegram_monitor";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("<div style='color:red; padding:20px;'>Koneksi Database Gagal: " . mysqli_connect_error() . "</div>");
}

// Set timezone agar grafik akurat sesuai waktu lokal
date_default_timezone_set('Asia/Jakarta');
mysqli_set_charset($conn, "utf8mb4");
?>