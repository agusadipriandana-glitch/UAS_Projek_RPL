<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../config/koneksi.php';

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $tanggapan = mysqli_real_escape_string($koneksi, $_POST['tanggapan']);
    $tanggal_update = date('Y-m-d H:i:s');
    
    $query = "UPDATE pengaduan 
              SET status='$status', tanggapan_admin='$tanggapan', tanggal_update='$tanggal_update' 
              WHERE id_pengaduan='$id'";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Status berhasil diupdate!'); window.location='data_pengaduan.php';</script>";
    } else {
        echo "<script>alert('Gagal update status!'); window.location='data_pengaduan.php';</script>";
    }
} else {
    header("Location: data_pengaduan.php");
    exit();
}
?>