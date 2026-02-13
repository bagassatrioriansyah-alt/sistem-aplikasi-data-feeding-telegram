<?php
session_start();
// Memanggil file koneksi database
include 'database.php';

if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// Ambil data rekapitulasi
$summary = mysqli_query($conn, "SELECT keyword_found, COUNT(*) as total FROM messages GROUP BY keyword_found");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siber Kemhan | Intelligence Report</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-dark: #0d1117;
            --panel-color: #161b22;
            --neon-blue: #58a6ff;
            --neon-glow: rgba(88, 166, 255, 0.3);
            --text-main: #c9d1d9;
            --text-dim: #8b949e;
            --border: #30363d;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', Roboto, sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--panel-color);
            height: 100vh;
            position: fixed;
            padding: 30px 20px;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
        }

        .sidebar h3 { 
            color: var(--neon-blue); 
            text-shadow: 0 0 10px var(--neon-glow);
            text-align: center; 
            margin-bottom: 40px; 
        }

        .menu-link {
            color: var(--text-dim);
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.3s;
        }

        .menu-link:hover, .menu-link.active {
            background: rgba(88, 166, 255, 0.1);
            color: var(--neon-blue);
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 50px;
            width: calc(100% - 260px);
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        h1 { margin: 0; font-weight: 600; font-size: 28px; }
        .neon-text { color: var(--neon-blue); }

        .print-action {
            background: transparent;
            border: 1px solid var(--neon-blue);
            color: var(--neon-blue);
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .print-action:hover {
            background: var(--neon-blue);
            color: white;
        }

        .report-card {
            background: var(--panel-color);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .stat-item { margin-bottom: 25px; }

        .stat-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .progress-bg {
            height: 10px;
            background: #0d1117;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-bar { 
            height: 100%; 
            background: var(--neon-blue);
            box-shadow: 0 0 10px var(--neon-glow);
        }

        @media print {
            .sidebar, .print-action { display: none !important; }
            .main-content { margin-left: 0; padding: 20px; width: 100%; }
            body { background: white; color: black; }
            .report-card { border: 1px solid #ccc; background: white; color: black; box-shadow: none; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3><i class="fas fa-shield-halved"></i> CORE MONITOR</h3>
        <a href="index.php" class="menu-link"><i class="fas fa-terminal"></i> Dashboard</a>
        <a href="user_management.php" class="menu-link"><i class="fas fa-users-cog"></i> Users</a>
        <a href="reports.php" class="menu-link active"><i class="fas fa-file-invoice"></i> Reports</a>
        
        <a href="logout.php" class="menu-link" style="margin-top: auto; color: #f85149;">
            <i class="fas fa-power-off"></i> Logout
        </a>
    </div>

    <div class="main-content">
        <header class="report-header">
            <div>
                <h1>SYSTEM <span class="neon-text">REPORTS</span></h1>
                <p style="color: var(--text-dim); margin-top: 5px;">Generated on: <?= date('d F Y | H:i'); ?></p>
            </div>
            <button onclick="window.print()" class="print-action">
                <i class="fas fa-file-pdf"></i> EXPORT PDF
            </button>
        </header>

        <div class="report-card">
            <h2 style="font-size: 18px; margin-bottom: 30px; color: var(--text-dim);">
                <i class="fas fa-chart-bar"></i> Data Rekapitulasi Keyword
            </h2>
            
            <div class="stats-container">
                <?php while($s = mysqli_fetch_assoc($summary)) : ?>
                <div class="stat-item">
                    <div class="stat-info">
                        <span style="font-weight: bold;"><?= strtoupper($s['keyword_found']); ?></span>
                        <span style="color: var(--neon-blue);"><?= number_format($s['total']); ?> DETECTS</span>
                    </div>
                    <div class="progress-bg">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

</body>
</html>