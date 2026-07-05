<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Ambil data foto dulu untuk dihapus dari folder
    $query = mysqli_query($koneksi, "SELECT foto_bukti FROM pengaduan WHERE id_pengaduan = '$id'");
    $data = mysqli_fetch_assoc($query);
    
    if ($data) {
        // Hapus file foto dari folder jika ada
        if (!empty($data['foto_bukti'])) {
            $file_path = "../assets/uploads/" . $data['foto_bukti'];
            if (file_exists($file_path)) {
                unlink($file_path); // Hapus file fisik
            }
        }
        
        // Hapus data dari database
        $delete = mysqli_query($koneksi, "DELETE FROM pengaduan WHERE id_pengaduan = '$id'");
        
        if ($delete) {
            echo "<script>alert('Pengaduan berhasil dihapus!'); window.location='data_pengaduan.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus pengaduan!'); window.location='data_pengaduan.php';</script>";
        }
    } else {
        echo "<script>alert('Data pengaduan tidak ditemukan!'); window.location='data_pengaduan.php';</script>";
    }
} else {
    header("Location: data_pengaduan.php");
    exit();
}
?>