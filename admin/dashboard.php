<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../config/koneksi.php';

// Statistik
$total = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pengaduan"));
$menunggu = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE status='Menunggu'"));
$diproses = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE status='Diproses'"));
$selesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE status='Selesai'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f4f4f4; }
        .navbar { background: #333; color: white; padding: 15px 30px; display: flex; justify-content: space-between; }
        .navbar h2 { font-size: 20px; }
        .navbar a { color: white; text-decoration: none; margin-left: 20px; }
        .container { padding: 30px; max-width: 1200px; margin: 0 auto; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .stat-card h3 { font-size: 36px; color: #667eea; margin-bottom: 10px; }
        .stat-card p { color: #666; }
        .menu { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .menu h3 { margin-bottom: 15px; }
        .menu a { display: inline-block; background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px; }
        .menu a:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Dashboard Admin - <?php echo $_SESSION['nama']; ?></h2>
        <div>
            <a href="data_pengaduan.php">Data Pengaduan</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="stats">
            <div class="stat-card">
                <h3><?php echo $total; ?></h3>
                <p>Total Pengaduan</p>
            </div>
            <div class="stat-card">
                <h3 style="color: #ffc107;"><?php echo $menunggu; ?></h3>
                <p>Menunggu</p>
            </div>
            <div class="stat-card">
                <h3 style="color: #17a2b8;"><?php echo $diproses; ?></h3>
                <p>Diproses</p>
            </div>
            <div class="stat-card">
                <h3 style="color: #28a745;"><?php echo $selesai; ?></h3>
                <p>Selesai</p>
            </div>
        </div>
        
        <div class="menu">
            <h3>Menu Admin</h3>
            <a href="data_pengaduan.php">📋 Kelola Pengaduan</a>
        </div>
    </div>
</body>
</html>