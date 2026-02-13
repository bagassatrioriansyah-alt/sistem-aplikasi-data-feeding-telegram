<?php
$host     = "localhost";
$username = "root";      // Username default XAMPP
$password = "";          // Password default XAMPP biasanya kosong
$database = "monitoring_telegram"; // Sesuaikan dengan nama database Anda

try {
    // Membuat koneksi PDO
    $conn = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    
    // Mengatur mode error agar jika ada salah langsung terlihat
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ATTR_ERRMODE_EXCEPTION);
    
    // Jika ingin cek koneksi berhasil (bisa dihapus nanti)
    // echo "Koneksi Berhasil!"; 
} catch(PDOException $e) {
    echo "Koneksi Gagal: " . $e->getMessage();
}
?>