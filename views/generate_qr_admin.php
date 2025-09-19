<?php
require __DIR__ . '/../vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;


// Token unik harian (misalnya berdasarkan tanggal + 'admin')
$token = md5('admin-' . date('Y-m-d')); 

// (Opsional) Simpan token admin ke database
// $conn->query("REPLACE INTO qr_tokens (tanggal, token, role) VALUES (CURDATE(), '$token', 'admin')");

// Link absensi untuk admin
$link_absen = "http://localhost/Absensi/views/absen_admin.php?token=" . $token;

// Buat QR Code
$qr = QrCode::create($link_absen)
    ->setSize(250)
    ->setMargin(10);

$writer = new PngWriter();
$result = $writer->write($qr);

// Output ke browser
header('Content-Type: ' . $result->getMimeType());
echo $result->getString();
exit;
