<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'masyarakat') {
    header("Location: ../login.php");
    exit();
}
include '../config/koneksi.php';

if (isset($_POST['kirim'])) {
    $id_user = $_SESSION['id_user'];
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    
    // Upload foto
    $foto_bukti = "";
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $ukuran = $_FILES['foto']['size'];
        $tipe = $_FILES['foto']['type'];
        
        // Validasi tipe file
        $tipe_diizinkan = ['image/jpeg', 'image/jpg', 'image/png'];
        if (in_array($tipe, $tipe_diizinkan) && $ukuran <= 2097152) { // 2MB
            $foto_baru = time() . "_" . preg_replace('/[^a-zA-Z0-9.]/', '_', $foto);
            $folder = "../assets/uploads/";
            
            if (move_uploaded_file($tmp, $folder . $foto_baru)) {
                $foto_bukti = $foto_baru;
            }
        }
    }
    
    $query = "INSERT INTO pengaduan (id_user, kategori, lokasi_kejadian, deskripsi, foto_bukti, status) 
              VALUES ('$id_user', '$kategori', '$lokasi', '$deskripsi', '$foto_bukti', 'Menunggu')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Pengaduan berhasil dikirim!'); window.location='riwayat_pengaduan.php';</script>";
    } else {
        echo "<script>alert('Gagal mengirim pengaduan!'); window.location='buat_pengaduan.php';</script>";
    }
} else {
    header("Location: buat_pengaduan.php");
    exit();
}
?>