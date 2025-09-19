<?php
// Konfigurasi database
$host     = "localhost";   // biasanya localhost
$user     = "root";        // default XAMPP/MAMP user
$password = "";            // default XAMPP/MAMP password kosong
$database = "absensi";     // nama database yang tadi dibuat

// Koneksi ke database
$conn = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set timezone (opsional, biar jam sesuai Indonesia)
date_default_timezone_set("Asia/Jakarta");
?>
