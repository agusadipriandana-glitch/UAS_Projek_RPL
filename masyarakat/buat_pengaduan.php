<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'masyarakat') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Pengaduan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f4f4f4; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { margin-bottom: 20px; }
        .back-btn { display: inline-block; background: #6c757d; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group select, .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .form-group textarea { resize: vertical; }
        button { background: #28a745; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background: #218838; }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Kembali</a>
        <h2> Buat Pengaduan Baru</h2>
        
        <form action="proses_pengaduan.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Kategori Gangguan *</label>
                <select name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Infrastruktur & Akses">Infrastruktur & Akses (Jalan rusak, dll)</option>
                    <option value="Lingkungan & Kesehatan">Lingkungan & Kesehatan (Debu, kebisingan)</option>
                    <option value="Keselamatan Publik">Keselamatan Publik (Galian terbuka, dll)</option>
                    <option value="Fasilitas Umum">Fasilitas Umum (Drainase, air, listrik)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Lokasi Kejadian *</label>
                <input type="text" name="lokasi" placeholder="Contoh: Jl. Raya Denpasar No. 123" required>
            </div>
            
            <div class="form-group">
                <label>Deskripsi Gangguan *</label>
                <textarea name="deskripsi" rows="5" placeholder="Jelaskan detail gangguan..." required></textarea>
            </div>
            
            <div class="form-group">
                <label>Foto Bukti (Opsional)</label>
                <input type="file" name="foto" accept="image/*">
                <small>Format: JPG, PNG, JPEG. Maksimal 2MB.</small>
            </div>
            
            <button type="submit" name="kirim">📤 Kirim Pengaduan</button>
        </form>
    </div>
</body>
</html>