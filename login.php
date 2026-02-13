<?php
session_start();

// 1. Cek jika sudah login, langsung ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// 2. Koneksi ke Database
$conn = mysqli_connect("localhost", "root", "", "telegram_monitor");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// 3. Proses Login
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; 

    // Cari user berdasarkan username
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // --- PERBAIKAN DI SINI ---
        // Tidak lagi menggunakan password_verify (hash), 
        // tapi langsung membandingkan teks asli Kemhan123
        if ($password === $row['password']) {
            
            // Set session data
            $_SESSION['login'] = true;
            $_SESSION['nama'] = $row['nama_lengkap'];
            $_SESSION['role'] = $row['role'];

            header("Location: index.php");
            exit;
        }
    }

    // Jika username tidak ada atau password tidak cocok
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siber | Kementerian Pertahanan RI</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #0d1117; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: #161b22; padding: 40px; border-radius: 12px; border: 1px solid #30363d; width: 360px; box-shadow: 0 8px 24px rgba(0,0,0,0.5); text-align: center; }
        h2 { color: #58a6ff; margin-bottom: 5px; font-weight: 600; }
        p { color: #8b949e; margin-bottom: 30px; font-size: 14px; letter-spacing: 1px; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; background-color: #0d1117; border: 1px solid #30363d; border-radius: 6px; color: #c9d1d9; font-size: 15px; box-sizing: border-box; transition: 0.3s; }
        input:focus { border-color: #58a6ff; outline: none; box-shadow: 0 0 5px rgba(88, 166, 255, 0.3); }
        button { width: 100%; padding: 12px; background-color: #238636; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 15px; transition: 0.2s; margin-top: 10px; }
        button:hover { background-color: #2ea043; }
        .error-msg { color: #f85149; background: rgba(248, 81, 73, 0.1); padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 13px; border: 1px solid rgba(248, 81, 73, 0.2); }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>🛡️ LOGIN SIBER</h2>
        <p>Kementerian Pertahanan RI</p>

        <?php if (isset($error)) : ?>
            <div class="error-msg">Username atau Password Salah!</div>
        <?php endif; ?>

        <form action="" method="POST">
            <input type="text" name="username" placeholder="Username" required autofocus>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">MASUK SISTEM</button>
        </form>
    </div>

</body>
</html>