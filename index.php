<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Dampak Proyek Konstruksi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f4f4f4; }
        .navbar { background: #333; color: white; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; }
        .navbar h1 { font-size: 20px; }
        .nav-links a { color: white; text-decoration: none; margin-left: 20px; padding: 8px 15px; border-radius: 5px; }
        .nav-links a:hover { background: #555; }
        .btn-login { background: #007bff; }
        .btn-register { background: #28a745; }
        .hero { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 100px 50px; text-align: center; }
        .hero h2 { font-size: 48px; margin-bottom: 20px; }
        .hero p { font-size: 18px; margin-bottom: 30px; }
        .hero-btn { background: white; color: #667eea; padding: 15px 40px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; }
        .features { padding: 50px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; max-width: 1200px; margin: 0 auto; }
        .feature-card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .feature-card h3 { color: #667eea; margin-bottom: 15px; }
        .footer { background: #333; color: white; text-align: center; padding: 20px; margin-top: 50px; }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Sistem Pengaduan Proyek</h1>
        <div class="nav-links">
            <?php if(isset($_SESSION['role'])): ?>
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="admin/dashboard.php">Dashboard Admin</a>
                <?php else: ?>
                    <a href="masyarakat/dashboard.php">Dashboard</a>
                <?php endif; ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Login</a>
                <a href="register.php" class="btn-register">Daftar</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="hero">
        <h2>Sistem Pengaduan Dampak Proyek Konstruksi</h2>
        <p>Laporkan gangguan dari proyek konstruksi di sekitar Anda dengan mudah dan terstruktur</p>
        <a href="register.php" class="hero-btn">Mulai Melaporkan</a>
    </div>

    <div class="features">
        <div class="feature-card">
            <h3>📝 Laporan Mudah</h3>
            <p>Isi formulir pengaduan dengan kategori, lokasi, dan upload foto bukti</p>
        </div>
        <div class="feature-card">
            <h3>📊 Tracking Status</h3>
            <p>Pantau status pengaduan Anda secara real-time (Menunggu, Diproses, Selesai)</p>
        </div>
        <div class="feature-card">
            <h3> Tanggapan Cepat</h3>
            <p>Dapatkan respons dan tindak lanjut dari manajemen proyek</p>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2026 Sistem Pengaduan Dampak Proyek Konstruksi. All rights reserved.</p>
    </div>
</body>
</html>