<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "pegawai") {
    header("Location: ../views/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Lokasi kantor (latitude & longitude)
$kantor_lat = -6.917464;  // contoh: Bandung
$kantor_lng = 107.619123;
$radius     = 100; // meter (maks jarak absen)

// Fungsi hitung jarak 2 titik koordinat
function hitungJarak($lat1, $lon1, $lat2, $lon2) {
    $earth_radius = 6371000; // meter
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    $a = sin($dLat/2) * sin($dLat/2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon/2) * sin($dLon/2);

    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $earth_radius * $c;
}

// === PROSES ABSEN ===
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $latitude  = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $qr_code   = $_POST['qr_code'];

    // Ambil QR terbaru dari database (berlaku per hari)
    $tanggal = date("Y-m-d");
    $q = mysqli_query($conn, "SELECT * FROM qr_codes WHERE tanggal='$tanggal' LIMIT 1");
    $qr_data = mysqli_fetch_assoc($q);

    if (!$qr_data || $qr_code != $qr_data['kode']) {
        echo "<script>alert('QR Code tidak valid atau sudah kedaluwarsa!'); window.location='../views/absen.php';</script>";
        exit;
    }

    // Cek jarak lokasi dengan kantor
    $jarak = hitungJarak($kantor_lat, $kantor_lng, $latitude, $longitude);
    $status = ($jarak <= $radius) ? "Hadir" : "Gagal";

    // Simpan ke database
    $jam = date("H:i:s");

    $sql = "INSERT INTO absensi (user_id, tanggal, jam, latitude, longitude, status) 
            VALUES ('$user_id', '$tanggal', '$jam', '$latitude', '$longitude', '$status')";
    mysqli_query($conn, $sql);

    echo "<script>alert('Absensi $status!'); window.location='../views/dashboard_pegawai.php';</script>";
}
?>
