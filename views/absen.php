<?php
session_start();
include "../config/config.php";

// Cek login pegawai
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

// Jika absen dipost
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $latitude  = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $qr_code   = $_POST['qr_code'];

    // Validasi QR Code (contoh: harus sama dengan kode dari admin)
    $valid_qr = "ABSEN-2025"; // nanti bisa ambil dari database
    if ($qr_code != $valid_qr) {
        die("QR Code tidak valid!");
    }

    // Cek jarak lokasi dengan kantor
    $jarak = hitungJarak($kantor_lat, $kantor_lng, $latitude, $longitude);

    $status = ($jarak <= $radius) ? "Hadir" : "Gagal";

    // Simpan ke database
    $tanggal = date("Y-m-d");
    $jam     = date("H:i:s");

    $sql = "INSERT INTO absensi (user_id, tanggal, jam, latitude, longitude, status) 
            VALUES ('$user_id', '$tanggal', '$jam', '$latitude', '$longitude', '$status')";
    mysqli_query($conn, $sql);

    echo "<script>alert('Absensi $status!'); window.location='../views/dashboard_pegawai.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Absen QR</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script>
    // Ambil lokasi GPS otomatis
    function getLocation() {
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition);
      } else {
        alert("Browser tidak mendukung GPS.");
      }
    }

    function showPosition(position) {
      document.getElementById("latitude").value = position.coords.latitude;
      document.getElementById("longitude").value = position.coords.longitude;
    }
  </script>
</head>
<body onload="getLocation()">

<div class="container">
  <h2>Absen dengan QR Code</h2>
  <form method="POST" action="">
    <label>QR Code:</label>
    <input type="text" name="qr_code" placeholder="Scan / Masukkan QR Code" required>

    <input type="hidden" name="latitude" id="latitude">
    <input type="hidden" name="longitude" id="longitude">

    <button type="submit">Absen Sekarang</button>
  </form>
</div>

</body>
</html>
