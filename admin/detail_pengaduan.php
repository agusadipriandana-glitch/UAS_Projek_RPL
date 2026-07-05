<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: data_pengaduan.php");
    exit();
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT p.*, u.nama_lengkap, u.no_telepon, u.alamat 
                                 FROM pengaduan p 
                                 JOIN users u ON p.id_user = u.id_user 
                                 WHERE p.id_pengaduan = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: data_pengaduan.php");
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
        .info-table { width: 100%; margin-bottom: 30px; }
        .info-table td { padding: 10px; border-bottom: 1px solid #eee; }
        .info-table td:first-child { font-weight: bold; width: 200px; }
        .foto-bukti { max-width: 400px; border-radius: 5px; }
        .form-update { background: #f8f9fa; padding: 20px; border-radius: 5px; }
        .form-update label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-update select, .form-update textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .form-update button { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .form-update button:hover { background: #218838; }
    </style>
</head>
<body>
    <div class="container">
        <a href="data_pengaduan.php" class="back-btn">← Kembali</a>
        <h2>📄 Detail Pengaduan #<?php echo $data['id_pengaduan']; ?></h2>
        
        <table class="info-table">
            <tr><td>Pelapor</td><td><?php echo $data['nama_lengkap']; ?></td></tr>
            <tr><td>No. Telepon</td><td><?php echo $data['no_telepon']; ?></td></tr>
            <tr><td>Alamat</td><td><?php echo $data['alamat']; ?></td></tr>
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
            <tr><td>Tanggal Lapor</td><td><?php echo date('d/m/Y H:i', strtotime($data['tanggal_lapor'])); ?></td></tr>
            <tr><td>Status Saat Ini</td><td><strong><?php echo $data['status']; ?></strong></td></tr>
        </table>
        
        <div class="form-update">
            <h3>Update Status & Tanggapan</h3>
            <form action="update_status.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $data['id_pengaduan']; ?>">
                
                <label>Status:</label>
                <select name="status" required>
                    <option value="Menunggu" <?php if($data['status']=='Menunggu') echo 'selected'; ?>>Menunggu</option>
                    <option value="Diproses" <?php if($data['status']=='Diproses') echo 'selected'; ?>>Diproses</option>
                    <option value="Selesai" <?php if($data['status']=='Selesai') echo 'selected'; ?>>Selesai</option>
                    <option value="Ditolak" <?php if($data['status']=='Ditolak') echo 'selected'; ?>>Ditolak</option>
                </select>
                
                <label>Tanggapan Admin:</label>
                <textarea name="tanggapan" rows="5" placeholder="Berikan tanggapan atau tindak lanjut..."><?php echo $data['tanggapan_admin']; ?></textarea>
                
                <button type="submit" name="update">💾 Simpan Perubahan</button>
            </form>
            
            <hr style="margin: 30px 0; border: none; border-top: 1px solid #ddd;">
            
            <div style="background: #fff3cd; padding: 20px; border-radius: 5px; border-left: 4px solid #ffc107;">
                <h3 style="color: #856404; margin-bottom: 10px;">️ Zona Berbahaya</h3>
                <p style="margin-bottom: 15px; color: #666;">Hapus pengaduan ini secara permanen. Tindakan ini tidak dapat dibatalkan.</p>
                <a href="hapus_pengaduan.php?id=<?php echo $data['id_pengaduan']; ?>" 
                class="btn-hapus" 
                style="background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;"
                onclick="return confirm('⚠️ PERINGATAN!\n\nAnda yakin ingin menghapus pengaduan #<?php echo $data['id_pengaduan']; ?> secara permanen?\n\nSemua data termasuk foto bukti akan dihapus dan tidak dapat dikembalikan!');">
                ️ Hapus Pengaduan Ini
                </a>
            </div>
        </div>
    </div>
</body>
</html>