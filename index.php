<?php
session_start();
// Proteksi halaman: pastikan session login aktif [cite: 2026-02-13]
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// Koneksi ke database [cite: 2026-02-13]
$conn = mysqli_connect("localhost", "root", "", "telegram_monitor");

// 1. Data Kategori (Distribution) - Mengambil data untuk grafik lingkaran [cite: 2026-02-13]
$res_kat = mysqli_query($conn, "SELECT keyword_found, COUNT(*) as jml FROM messages GROUP BY keyword_found");
$kat_labels = []; $kat_data = [];
while($r = mysqli_fetch_assoc($res_kat)){ 
    $kat_labels[] = strtoupper($r['keyword_found']); 
    $kat_data[] = (int)$r['jml']; 
}

// 2. Data Trend Otomatis (7 Hari Terakhir) - Query dinamis mengikuti kalender [cite: 2026-02-13]
$res_trend = mysqli_query($conn, "
    SELECT DATE(message_date) as tgl, COUNT(*) as jml 
    FROM messages 
    WHERE message_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(message_date) 
    ORDER BY tgl ASC
");

$tgl_labels = []; $tgl_data = [];
while($r = mysqli_fetch_assoc($res_trend)){ 
    // Format label: Hari, Tanggal Bulan Tahun (Contoh: Fri, 13 Feb 2026) [cite: 2026-02-13]
    $tgl_labels[] = date('D, d M Y', strtotime($r['tgl'])); 
    $tgl_data[] = (int)$r['jml']; 
}

// Fallback jika data trend kosong hari ini
if(empty($tgl_labels)){ 
    $tgl_labels = [date('D, d M Y')]; 
    $tgl_data = [0]; 
}

// Ambil 50 traffic terbaru untuk tabel [cite: 2026-02-13]
$messages = mysqli_query($conn, "SELECT * FROM messages ORDER BY message_date DESC LIMIT 50");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Command Center | Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="sidebar">
        <h3><i class="fas fa-shield-halved"></i> CORE MONITOR</h3>
        <a href="index.php" class="menu-link active"><i class="fas fa-terminal"></i> Dashboard</a>
        <a href="user_management.php" class="menu-link"><i class="fas fa-users-cog"></i> Users</a>
        <a href="reports.php" class="menu-link"><i class="fas fa-database"></i> Database</a>
        
        <div style="position: absolute; bottom: 30px; width: calc(100% - 40px);">
            <a href="logout.php" class="menu-link" style="color: #ff4d4d; border: 1px solid rgba(255,77,77,0.2)">
                <i class="fas fa-power-off"></i> Logout
            </a>
        </div>
    </div>

    <div class="main">
        <header style="margin-bottom: 30px;">
            <h2 style="margin:0; font-weight: 300;">
                ACCESS GRANTED: <span style="color: #00f2ff;"><?= htmlspecialchars($_SESSION['nama'] ?? 'Vernanda Iqbal'); ?></span>
            </h2>
            <div style="color: #8b949e; font-size: 12px; margin-top: 5px;">
                <i class="fas fa-circle" style="color: #00c853; font-size: 8px;"></i> System Online | <?= date('l, d F Y'); ?>
            </div>
        </header>

        <div class="grid">
            <div class="card">
                <h4 style="margin-top:0; font-size: 14px; color: #8b949e;">DISTRIBUTION</h4>
                <div style="height: 250px;"><canvas id="chartKat"></canvas></div>
            </div>
            <div class="card">
                <h4 style="margin-top:0; font-size: 14px; color: #8b949e;">7-DAY ACTIVITY TREND</h4>
                <div style="height: 250px;"><canvas id="chartTrend"></canvas></div>
            </div>
        </div>

        <div class="card">
            <h4 style="margin-top:0; font-size: 14px; color: #8b949e;">DETECTED TRAFFIC</h4>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>TIMESTAMP</th>
                            <th>VECTOR</th>
                            <th>MESSAGE PREVIEW</th>
                            <th style="text-align: center;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($m = mysqli_fetch_assoc($messages)) : ?>
                        <tr>
                            <td style="font-family: monospace;"><?= date('d.m.y | H:i', strtotime($m['message_date'])); ?></td>
                            <td>
                                <span class="badge" style="border: 1px solid #00f2ff; color: #00f2ff; font-size: 10px; padding: 2px 8px;">
                                    <?= strtoupper($m['keyword_found']); ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars(substr($m['message_text'], 0, 70)); ?>...</td>
                            <td style="text-align: center;">
                                <a href="delete.php?id=<?= $m['id']; ?>" style="color: #ff4d4d;" onclick="return confirm('Purge data dari database?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        Chart.defaults.color = '#8b949e';
        Chart.defaults.font.family = 'monospace';
        
        // Doughnut Chart (Distribusi Kategori) [cite: 2026-02-13]
        new Chart(document.getElementById('chartKat'), {
            type: 'doughnut',
            data: { 
                labels: <?= json_encode($kat_labels); ?>, 
                datasets: [{ 
                    data: <?= json_encode($kat_data); ?>, 
                    backgroundColor: ['#e67e22', '#ff4d4d', '#2980b9', '#f1c40f'],
                    borderWidth: 0,
                    hoverOffset: 20
                }] 
            },
            options: { 
                maintainAspectRatio: false, 
                cutout: '78%', 
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } } 
            }
        });

        // Line Chart (Trend Aktivitas 7 Hari) [cite: 2026-02-13]
        new Chart(document.getElementById('chartTrend'), {
            type: 'line',
            data: { 
                labels: <?= json_encode($tgl_labels); ?>, 
                datasets: [{ 
                    label: 'Traffic Log', 
                    data: <?= json_encode($tgl_data); ?>, 
                    borderColor: '#00f2ff', 
                    backgroundColor: 'rgba(0, 242, 255, 0.1)',
                    fill: true, 
                    tension: 0.4, 
                    pointRadius: 5,
                    pointBackgroundColor: '#00f2ff'
                }] 
            },
            options: { 
                maintainAspectRatio: false, 
                scales: { 
                    y: { beginAtZero: true, ticks: { stepSize: 1 } },
                    x: { grid: { display: false } }
                },
                plugins: { legend: { display: false } }
            }
        });
    </script>
</body>
</html>