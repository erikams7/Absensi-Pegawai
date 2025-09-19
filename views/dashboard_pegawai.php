<?php
session_start();
require __DIR__ . '/../config/config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data user dari tabel users
$queryUser = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
if (!$queryUser) {
    die("Query User Error: " . mysqli_error($conn));
}
$user = mysqli_fetch_assoc($queryUser);

// Ambil riwayat absensi dari tabel absensi_pegawai
$queryAbsensi = mysqli_query($conn, "
    SELECT a.*, u.nama 
    FROM absensi_pegawai a
    JOIN users u ON a.user_id = u.id
    WHERE a.user_id = '$user_id'
    ORDER BY a.tanggal DESC
");
if (!$queryAbsensi) {
    die("Query Absensi Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #198754; /* hijau sama kayak admin */
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
        }
        .sidebar a {
            color: #fff;
            display: block;
            padding: 10px 20px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #146c43;
        }
        .content {
            margin-left: 220px;
            padding: 20px;
        }
        table th {
            background: #198754;
            color: white;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center">Dashboard Pegawai</h4>
        <a href="dashboard_pegawai.php">🏠 Beranda</a>
        <a href="absen_qr.php">📷 Absen QR</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- Content -->
    <div class="content">
        <h3>Selamat Datang, <?= htmlspecialchars($user['nama']); ?> 👋</h3>
        <p><strong>NIP:</strong> - (belum ada field NIP di tabel users)</p>

        <h4>Riwayat Absensi Anda</h4>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($queryAbsensi) > 0) {
                    while ($row = mysqli_fetch_assoc($queryAbsensi)) {
                        echo "<tr>
                                <td>".htmlspecialchars($row['tanggal'])."</td>
                                <td>".($row['jam_masuk'] ?? '-')."</td>
                                <td>".($row['jam_pulang'] ?? '-')."</td>
                                <td>".htmlspecialchars($row['lokasi'] ?? '-')."</td>
                                <td>".htmlspecialchars($row['status'])."</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center'>⚠️ Belum ada data absensi</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
