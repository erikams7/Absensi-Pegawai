<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: ../views/login.php");
    exit;
}

// Buat kode unik untuk QR (misalnya ABSEN-YYYYMMDD)
$kode = "ABSEN-" . date("Ymd");
$tanggal = date("Y-m-d");

// Simpan ke database (hapus QR lama untuk hari ini agar tidak dobel)
mysqli_query($conn, "DELETE FROM qr_codes WHERE tanggal='$tanggal'");
mysqli_query($conn, "INSERT INTO qr_codes (kode, tanggal) VALUES ('$kode', '$tanggal')");

// Gunakan library QRCode
require_once "../vendor/phpqrcode/qrlib.php";

// Lokasi simpan file QR
$qr_dir = "../assets/qr/";
if (!file_exists($qr_dir)) {
    mkdir($qr_dir, 0777, true);
}
$qr_file = $qr_dir . $kode . ".png";

// Generate QR Code
QRcode::png($kode, $qr_file, QR_ECLEVEL_L, 6);

// Tampilkan hasil
echo "<h2>QR Code Berhasil Dibuat untuk Tanggal $tanggal</h2>";
echo "<img src='$qr_file' alt='QR Code'>";
echo "<p>Kode: <b>$kode</b></p>";
echo "<a href='../views/dashboard_admin.php'>Kembali ke Dashboard</a>";
?>
