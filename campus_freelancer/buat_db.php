<?php
$conn = mysqli_connect("localhost", "root", "");
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS db_campus_freelancer");
mysqli_select_db($conn, "db_campus_freelancer");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS pesan_kontak (
    id_pesan INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subjek VARCHAR(100) NOT NULL,
    isi_pesan TEXT NOT NULL,
    tanggal_kirim TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS info_kontak (
    id_info INT AUTO_INCREMENT PRIMARY KEY,
    judul_info VARCHAR(50) NOT NULL,
    detail_info VARCHAR(255) NOT NULL
)");

$cek = mysqli_query($conn, "SELECT * FROM info_kontak");
if (mysqli_num_rows($cek) == 0) {
    mysqli_query($conn, "INSERT INTO info_kontak (judul_info, detail_info) VALUES 
    ('Email', 'support@campusfreelance.id'),
    ('Lokasi', 'Gedung Kampus UKRI, Bandung')");
}

echo "<h2>SUKSES! Database dan Tabel Berhasil Dibuat!</h2>";
echo "<a href='kontak.php'>Klik di sini untuk membuka Halaman Kontak</a>";
?>