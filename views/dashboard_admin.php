<?php
session_start();
require_once "../config/config.php";

// Cek role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
    exit;
}

// Ambil data absensi + nama user (tanpa u.nip supaya tidak error)
$query = "
    SELECT a.*, u.nama, u.id AS uid
    FROM absensi_pegawai a
    LEFT JOIN users u ON a.user_id = u.id
    ORDER BY a.tanggal DESC, a.jam_masuk DESC
";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Error: " . mysqli_error($conn) . " <br>Query: " . htmlspecialchars($query));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      height: 100vh;
      background: #198754;
      padding: 20px;
      color: white;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      margin: 10px 0;
      padding: 8px;
      border-radius: 5px;
    }
    .sidebar a:hover {
      background: #145c32;
    }
    .content {
      padding: 20px;
    }
  </style>
</head>
<body>
<div class="d-flex">
  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="mb-4">Dashboard Admin</h4>
    <a href="dashboard_admin.php">🏠 Beranda</a>
    <a href="laporan.php">📊 Laporan</a>
    <a href="generate_qr_admin.php">🔑 Generate QR</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <!-- Konten -->
  <div class="content flex-fill">
    <div class="container">
      <h3 class="mb-4">📌 Rekap Absensi Pegawai</h3>
      <div class="card shadow-sm">
        <div class="card-body">
          <table class="table table-striped table-bordered table-hover text-center">
            <thead class="table-success">
              <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Lokasi</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $no = 1;
              if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){ ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['nip']; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= $row['tanggal']; ?></td>
                    <td><?= $row['jam_masuk']; ?></td>
                    <td><?= $row['jam_pulang']; ?></td>
                    <td><?= $row['lokasi']; ?></td>
                    <td>
                      <span class="badge bg-<?= $row['status'] == 'Hadir' ? 'success' : 'danger'; ?>">
                        <?= $row['status']; ?>
                      </span>
                    </td>
                  </tr>
                <?php }
              } else { ?>
                <tr>
                  <td colspan="8">Belum ada data absensi</td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>