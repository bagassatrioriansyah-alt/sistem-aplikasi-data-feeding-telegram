<?php
session_start();
include 'database.php';

// 1. Proteksi halaman: pastikan session 'login' dan 'role' sudah ada [cite: 2026-02-13]
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    // Jika belum login, arahkan ke login.php. Jika bukan admin, ke index.php [cite: 2026-02-13]
    header("Location: index.php");
    exit;
}

if (isset($_POST['register'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, strtolower(trim($_POST['username']))); // Bersihkan spasi & jadikan kecil
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // 2. Cek apakah username sudah dipakai di database [cite: 2026-02-13]
    $cek_user = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        // Tampilkan error jika username 'admin' atau lainnya sudah ada [cite: 2026-02-13]
        $error = "Username '$username' sudah terdaftar! Gunakan username lain.";
    } else {
        // 3. Enkripsi password untuk keamanan [cite: 2026-02-13]
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (username, password, nama_lengkap, role) 
                  VALUES ('$username', '$hashed_password', '$nama', '$role')";
        
        if (mysqli_query($conn, $query)) {
            // Jika berhasil, beri notifikasi dan pindah ke halaman manajemen [cite: 2026-02-13]
            echo "<script>
                    alert('Personel $nama berhasil ditambahkan!');
                    window.location='user_management.php';
                  </script>";
            exit;
        } else {
            $error = "Sistem Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Add Personnel | Core Monitor</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .form-container {
            max-width: 450px;
            margin: 60px auto;
            padding: 35px;
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.6);
        }
        input, select {
            width: 100%;
            padding: 12px;
            margin: 8px 0 20px 0;
            background: #0d1117;
            border: 1px solid #30363d;
            color: #e6edf3;
            border-radius: 6px;
            box-sizing: border-box;
        }
        input:focus { border-color: #00f2ff; outline: none; }
        .btn-submit {
            background: #00f2ff;
            color: #0d1117;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 6px;
            font-weight: 800;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-submit:hover { filter: brightness(1.1); box-shadow: 0 0 20px rgba(0, 242, 255, 0.4); }
        .error-box {
            background: rgba(255, 77, 77, 0.1);
            border: 1px solid #ff4d4d;
            color: #ff4d4d;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2 style="text-align: center; color: #00f2ff; margin-bottom: 5px; font-weight: 300;">
            <i class="fas fa-user-shield"></i> ENROLLMENT
        </h2>
        <p style="text-align: center; color: #8b949e; font-size: 12px; margin-bottom: 30px;">Tambahkan Personel ke Database Siber</p>

        <?php if(isset($error)) : ?>
            <div class="error-box">
                <i class="fas fa-exclamation-triangle"></i> <?= $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <label style="font-size: 12px; color: #8b949e;">NAMA LENGKAP (SESUAI IDENTITAS)</label>
            <input type="text" name="nama_lengkap" placeholder="Contoh: Budi Santoso" required autofocus>

            <label style="font-size: 12px; color: #8b949e;">USERNAME (UNIK / TANPA SPASI)</label>
            <input type="text" name="username" placeholder="Contoh: budi_cyber" required>

            <label style="font-size: 12px; color: #8b949e;">PASSWORD AKSES</label>
            <input type="password" name="password" placeholder="Masukkan password kuat..." required>

            <label style="font-size: 12px; color: #8b949e;">OTORITAS SISTEM</label>
            <select name="role">
                <option value="operator">OPERATOR (MONITORING ONLY)</option>
                <option value="admin">ADMIN (FULL CONTROL)</option>
            </select>

            <button type="submit" name="register" class="btn-submit">OTORISASI PERSONEL</button>
            <a href="user_management.php" style="display:block; text-align:center; margin-top:20px; color:#8b949e; text-decoration:none; font-size: 13px;">Kembali ke Manajemen</a>
        </form>
    </div>

</body>
</html>