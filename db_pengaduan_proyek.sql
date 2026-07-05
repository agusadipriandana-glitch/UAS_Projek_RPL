CREATE DATABASE IF NOT EXISTS db_pengaduan_proyek;
USE db_pengaduan_proyek;

-- Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id_user INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    no_telepon VARCHAR(20),
    alamat TEXT,
    role ENUM('masyarakat', 'admin') DEFAULT 'masyarakat',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Pengaduan
CREATE TABLE IF NOT EXISTS pengaduan (
    id_pengaduan INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_user INT(11) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    lokasi_kejadian VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    foto_bukti VARCHAR(255),
    tanggal_lapor DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Menunggu', 'Diproses', 'Selesai', 'Ditolak') DEFAULT 'Menunggu',
    tanggapan_admin TEXT,
    tanggal_update DATETIME,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

-- Data Admin Default (Username: admin, Password: admin123)
INSERT INTO users (nama_lengkap, username, password, role) 
VALUES ('Admin Proyek Konstruksi', 'admin', MD5('admin123'), 'admin');

-- Data Masyarakat Dummy
INSERT INTO users (nama_lengkap, username, password, no_telepon, alamat, role) 
VALUES 
('Budi Santoso', 'budi', MD5('budi123'), '081234567890', 'Jl. Raya Denpasar No. 123', 'masyarakat'),
('Siti Aminah', 'siti', MD5('siti123'), '081234567891', 'Jl. Gatot Subroto No. 45', 'masyarakat'),
('Agus Wijaya', 'agus', MD5('agus123'), '081234567892', 'Jl. Imam Bonjol No. 78', 'masyarakat');

-- Data Pengaduan Dummy
INSERT INTO pengaduan (id_user, kategori, lokasi_kejadian, deskripsi, foto_bukti, status, tanggapan_admin) 
VALUES 
(2, 'Infrastruktur & Akses', 'Jl. Raya Denpasar depan Proyek A', 'Jalan rusak akibat truk proyek, banyak lubang besar', NULL, 'Diproses', 'Tim kami akan melakukan perbaikan dalam 3 hari kerja'),
(3, 'Lingkungan & Kesehatan', 'Perumahan Green Valley Blok C', 'Debu dari proyek sangat mengganggu, terutama pagi hari', NULL, 'Menunggu', NULL),
(4, 'Keselamatan Publik', 'Jl. Gatot Subroto KM 5', 'Galian terbuka tanpa pengaman, berbahaya untuk pejalan kaki', NULL, 'Selesai', 'Sudah dipasang pagar pengaman dan rambu peringatan');