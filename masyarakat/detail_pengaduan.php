<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'masyarakat') {
    header("Location: ../login.php");
    exit();
}
include '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: riwayat_pengaduan.php");
    exit();
}

$id = $_GET['id'];
$id_user = $_SESSION['id_user'];

$query = mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE id_pengaduan='$id' AND id_user='$id_user'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: riwayat_pengaduan.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengaduan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f4f4f4; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { margin-bottom: 20px; }
        .back-btn { display: inline-block; background: #6c757d; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
        .info-table { width: 100%; }
        .info-table td { padding: 12px; border-bottom: 1px solid #eee; }
        .info-table td:first-child { font-weight: bold; width: 200px; }
        .foto-bukti { max-width: 400px; border-radius: 5px; }
        .tanggapan-box { background: #e7f3ff; padding: 15px; border-left: 4px solid #007bff; margin-top: 10px; border-radius: 5px; }
        .status { padding: 5px 15px; border-radius: 3px; font-weight: bold; display: inline-block; }
        .status-Menunggu { background: #ffc107; color: #000; }
        .status-Diproses { background: #17a2b8; color: white; }
        .status-Selesai { background: #28a745; color: white; }
        .status-Ditolak { background: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <a href="riwayat_pengaduan.php" class="back-btn">← Kembali</a>
        <h2>📄 Detail Pengaduan #<?php echo $data['id_pengaduan']; ?></h2>
        
        <table class="info-table">
            <tr><td>Tanggal Lapor</td><td><?php echo date('d/m/Y H:i', strtotime($data['tanggal_lapor'])); ?></td></tr>
            <tr><td>Kategori</td><td><?php echo $data['kategori']; ?></td></tr>
            <tr><td>Lokasi</td><td><?php echo $data['lokasi_kejadian']; ?></td></tr>
            <tr><td>Deskripsi</td><td><?php echo nl2br($data['deskripsi']); ?></td></tr>
            <tr><td>Foto Bukti</td><td>
                <?php if ($data['foto_bukti']): ?>
                    <img src="../assets/uploads/<?php echo $data['foto_bukti']; ?>" class="foto-bukti">
                <?php else: ?>
                    <em>Tidak ada foto</em>
                <?php endif; ?>
            </td></tr>
            <tr><td>Status</td><td><span class="status status-<?php echo $data['status']; ?>"><?php echo $data['status']; ?></span></td></tr>
            <tr><td>Tanggapan Admin</td><td>
                <?php if ($data['tanggapan_admin']): ?>
                    <div class="tanggapan-box">
                        <?php echo nl2br($data['tanggapan_admin']); ?>
                    </div>
                <?php else: ?>
                    <em>Belum ada tanggapan</em>
                <?php endif; ?>
            </td></tr>
        </table>
    </div>
</body>
</html>