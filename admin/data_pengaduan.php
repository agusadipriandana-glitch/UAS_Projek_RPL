<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengaduan - Admin</title>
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
        .btn-detail { background: #007bff; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 12px; margin-right: 5px; }
        .btn-detail:hover { background: #0056b3; }
        .btn-hapus { background: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 12px; }
        .btn-hapus:hover { background: #c82333; }
        .empty { text-align: center; padding: 20px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Kembali</a>
        <h2>📋 Data Semua Pengaduan</h2>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($koneksi, "SELECT p.*, u.nama_lengkap 
                                                 FROM pengaduan p 
                                                 JOIN users u ON p.id_user = u.id_user 
                                                 ORDER BY p.tanggal_lapor DESC");
                
                if (mysqli_num_rows($query) == 0) {
                    echo "<tr><td colspan='7' class='empty'>Belum ada data pengaduan</td></tr>";
                } else {
                    $no = 1;
                    while ($data = mysqli_fetch_assoc($query)) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($data['tanggal_lapor'])); ?></td>
                    <td><?php echo $data['nama_lengkap']; ?></td>
                    <td><?php echo $data['kategori']; ?></td>
                    <td><?php echo $data['lokasi_kejadian']; ?></td>
                    <td><span class="status status-<?php echo $data['status']; ?>"><?php echo $data['status']; ?></span></td>
                    <td>
                        <a href="detail_pengaduan.php?id=<?php echo $data['id_pengaduan']; ?>" class="btn-detail">Detail</a>
                        <a href="hapus_pengaduan.php?id=<?php echo $data['id_pengaduan']; ?>" 
                           class="btn-hapus" 
                           onclick="return confirm('⚠️ Yakin ingin menghapus pengaduan ini?\n\nTindakan ini tidak dapat dibatalkan!');">
                           Hapus
                        </a>
                    </td>
                </tr>
                <?php } } ?>
            </tbody>
        </table>
    </div>
</body>
</html>