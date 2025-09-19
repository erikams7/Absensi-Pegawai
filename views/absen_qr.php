<?php
session_start();
require __DIR__ . '/../config/config.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Data unik QR (misalnya id pegawai + tanggal hari ini)
$kode_qr = $_SESSION['user_id'] . "_" . date("Y-m-d");

// URL tujuan saat QR discan
$url_absen = "http://localhost/Absensi/views/proses_absen.php?kode_qr=" . urlencode($kode_qr);

// Panggil QR generator
include __DIR__ . "/../lib/phpqrcode/qrlib.php"; // ✅ path diperbaiki

// Buat folder temporary untuk simpan QR
$tempdir = __DIR__ . "/../temp/"; // ✅ path absolute
if (!file_exists($tempdir)) {
    mkdir($tempdir, 0777, true);
}

$filename = $tempdir . "qr_" . $_SESSION['user_id'] . ".png";
QRcode::png($url_absen, $filename, QR_ECLEVEL_L, 6);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>QR Absen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            background: #f8f9fa; 
        }
        .card { 
            text-align: center; 
            padding: 30px; 
            border-radius: 15px; 
        }
        img { 
            margin: 20px 0; 
        }
    </style>
</head>
<body>
    <div class="card shadow">
        <h3>Scan QR untuk Absen</h3>
        <img src="<?php echo "../temp/qr_" . $_SESSION['user_id'] . ".png"; ?>" alt="QR Code">
        <p>Silakan scan QR ini menggunakan HP Anda.</p>
    </div>
</body>
</html>
