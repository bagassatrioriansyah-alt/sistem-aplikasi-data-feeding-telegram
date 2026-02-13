<?php
session_start();

// 1. Proteksi halaman: pastikan session 'login' sudah aktif [cite: 2026-02-13]
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// 2. Gunakan include untuk koneksi agar lebih efisien [cite: 2026-02-13]
// Jika Anda belum punya file database.php, gunakan mysqli_connect di bawah ini
$conn = mysqli_connect("localhost", "root", "", "telegram_monitor");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 3. Ambil data personel - ORDER BY id DESC agar user terbaru muncul di atas [cite: 2026-02-13]
$query = "SELECT id, username, nama_lengkap, role FROM users ORDER BY id DESC";
$users = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siber Kemhan | User Management</title>
    
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="sidebar">
        <h3><i class="fas fa-shield-halved"></i> CORE MONITOR</h3>
        <a href="index.php" class="menu-link"><i class="fas fa-terminal"></i> Dashboard</a>
        <a href="user_management.php" class="menu-link active"><i class="fas fa-users-cog"></i> Users</a>
        <a href="reports.php" class="menu-link"><i class="fas fa-database"></i> Database</a>
        
        <div style="position: absolute; bottom: 30px; width: calc(100% - 40px);">
            <a href="logout.php" class="menu-link" style="color: #ff4d4d; border: 1px solid rgba(255,77,77,0.2)">
                <i class="fas fa-power-off"></i> Logout
            </a>
        </div>
    </div>

    <div class="main">
        <header style="margin-bottom: 30px;">
            <h2 style="margin:0; font-weight: 300; letter-spacing: 1px;">
                <i class="fas fa-users-gear" style="color: #00f2ff;"></i> DAFTAR PERSONEL SIBER
            </h2>
            <div style="color: #8b949e; font-size: 12px; margin-top: 5px;">
                Otoritas Akses: <span style="color: #00f2ff;"><?= strtoupper($_SESSION['role'] ?? 'OPERATOR'); ?></span>
            </div>
        </header>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h4 style="margin:0; font-size: 14px; color: #8b949e;">DATABASE USERS</h4>
                <a href="add_user.php" style="text-decoration: none; color: #00f2ff; font-size: 12px; border: 1px solid #00f2ff; padding: 5px 15px; border-radius: 20px; transition: 0.3s;">
                    <i class="fas fa-user-plus"></i> Tambah Personel
                </a>
            </div>

            <div class="table-container">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th>ID OPERATOR</th>
                            <th>USERNAME</th>
                            <th>NAMA LENGKAP</th>
                            <th>ROLE / OTORITAS</th>
                            <th style="text-align: center;">STATUS</th>
                            <th style="text-align: center;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($users)) : ?>
                        <tr>
                            <td style="font-family: monospace; color: #00f2ff;"><?= str_pad($row['id'], 4, "0", STR_PAD_LEFT); ?></td>
                            <td><strong><?= htmlspecialchars($row['username']); ?></strong></td>
                            <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td>
                                <span class="badge" style="border: 1px solid <?= $row['role'] == 'admin' ? '#00f2ff' : '#8b949e'; ?>; color: <?= $row['role'] == 'admin' ? '#00f2ff' : '#8b949e'; ?>; padding: 2px 8px; border-radius: 4px; font-size: 10px;">
                                    <?= strtoupper($row['role']); ?>
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <i class="fas fa-check-circle" style="color: #00c853;"></i> Verified
                            </td>
                            <td style="text-align: center;">
                                <?php if($row['username'] !== 'admin') : ?>
                                    <a href="delete_user.php?id=<?= $row['id']; ?>" onclick="return confirm('Hapus personel <?= $row['nama_lengkap']; ?>?')" style="color: #ff4d4d; text-decoration: none;">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                <?php else: ?>
                                    <i class="fas fa-lock" title="Master Admin Locked" style="color: #8b949e;"></i>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>