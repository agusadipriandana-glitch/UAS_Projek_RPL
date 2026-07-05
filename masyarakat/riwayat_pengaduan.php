<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'masyarakat') {
    header("Location: ../login.php");
    exit();
}
include '../config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pengaduan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f4f4f4; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { margin-bottom: 20px; }
        .back-btn { display: inline-block; background: #6c757d; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        tr:hover { background: #f5f5f5; }
        .status { padding: 5px 10px; border-radius: 3px; font-size: 12px; font-weight: bold; }
        .status-Menunggu { background: #ffc107; color: #000; }
        .status-Diproses { background: #17a2b8; color: white; }
        .status-Selesai { background: #28a745; color: white; }
        .status-Ditolak { background: #dc3545; color: white; }
        .btn-detail { background: #007bff; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 12px; }
        .btn-buat { display: inline-block; background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Kembali</a>
        <h2> Riwayat Pengaduan Saya</h2>
        <a href="buat_pengaduan.php" class="btn-buat">+ Buat Pengaduan Baru</a>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $id_user = $_SESSION['id_user'];
                $query = mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE id_user='$id_user' ORDER BY tanggal_lapor DESC");
                
                if (mysqli_num_rows($query) == 0) {
                    echo "<tr><td colspan='6' style='text-align:center;'>Belum ada pengaduan</td></tr>";
                } else {
                    $no = 1;
                    while ($data = mysqli_fetch_assoc($query)) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($data['tanggal_lapor'])); ?></td>
                    <td><?php echo $data['kategori']; ?></td>
                    <td><?php echo $data['lokasi_kejadian']; ?></td>
                    <td><span class="status status-<?php echo $data['status']; ?>"><?php echo $data['status']; ?></span></td>
                    <td><a href="detail_pengaduan.php?id=<?php echo $data['id_pengaduan']; ?>" class="btn-detail">Detail</a></td>
                </tr>
                <?php } } ?>
            </tbody>
        </table>
    </div>
</body>
</html>