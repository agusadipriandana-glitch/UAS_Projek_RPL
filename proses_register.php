<?php
include 'config/koneksi.php';

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);
    $no_telepon = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $role = 'masyarakat';
    
    // Cek username sudah ada atau belum
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        session_start();
        $_SESSION['error'] = "Username sudah digunakan! Silakan gunakan username lain.";
        header("Location: register.php");
        exit();
    }
    
    $query = "INSERT INTO users (nama_lengkap, username, password, no_telepon, alamat, role) 
              VALUES ('$nama', '$username', '$password', '$no_telepon', '$alamat', '$role')";
    
    if (mysqli_query($koneksi, $query)) {
        session_start();
        $_SESSION['success'] = "Registrasi berhasil! Silakan login dengan akun Anda.";
        header("Location: login.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    header("Location: register.php");
    exit();
}
?>