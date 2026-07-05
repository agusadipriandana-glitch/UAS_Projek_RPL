<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'masyarakat') {
    header("Location: ../login.php");
    exit();
}
include '../config/koneksi.php';

$id_user = $_SESSION['id_user'];
$total = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE id_user='$id_user'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Masyarakat</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f4f4f4; }
        .navbar { background: #333; color: white; padding: 15px 30px; display: flex; justify-content: space-between; }
        .navbar h2 { font-size: 20px; }
        .navbar a { color: white; text-decoration: none; margin-left: 20px; }
        .container { padding: 30px; max-width: 1200px; margin: 0 auto; }
        .welcome { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .welcome h2 { color: #667eea; margin-bottom: 10px; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .stat-card h3 { font-size: 36px; color: #667eea; margin-bottom: 10px; }
        .menu { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .menu a { display: inline-block; background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px; }
        .menu a:hover { background: #218838; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Dashboard - <?php echo $_SESSION['nama']; ?></h2>
        <div>
            <a href="riwayat_pengaduan.php">Riwayat</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="welcome">
            <h2>Selamat Datang!</h2>
            <p>Gunakan sistem ini untuk melaporkan dampak proyek konstruksi di sekitar Anda.</p>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <h3><?php echo $total; ?></h3>
                <p>Total Pengaduan Anda</p>
            </div>
        </div>
        
        <div class="menu">
            <h3>Menu</h3>
            <a href="buat_pengaduan.php">📝 Buat Pengaduan Baru</a>
            <a href="riwayat_pengaduan.php">📋 Riwayat Pengaduan</a>
        </div>
    </div>
</body>
</html>