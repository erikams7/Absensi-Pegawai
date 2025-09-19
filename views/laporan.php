<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Absensi</title>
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
    <a href="laporan.php" class="bg-light text-dark fw-bold">📊 Laporan</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <!-- Konten -->
  <div class="content flex-fill">
    <div class="container">
      <h3 class="mb-4">📄 Laporan Absensi</h3>

      <!-- Filter Tanggal -->
      <form method="get" class="row g-3 mb-4">
        <div class="col-auto">
          <label for="tanggal" class="col-form-label fw-bold">Pilih Tanggal:</label>
        </div>
        <div class="col-auto">
          <input type="date" id="tanggal" name="tanggal" value="<?= isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d'); ?>" class="form-control">
        </div>
        <div class="col-auto">
          <button type="submit" class="btn btn-success">Tampilkan</button>
        </div>
      </form>

      <!-- Tabel -->
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="mb-3">Rekap Laporan Absensi</h5>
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
              <!-- isi data laporan tetap -->
              <?php if (!empty($data)) { $no=1; foreach ($data as $row) { ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $row['nip']; ?></td>
                  <td><?= $row['nama']; ?></td>
                  <td><?= $row['tanggal']; ?></td>
                  <td><?= $row['jam_masuk']; ?></td>
                  <td><?= $row['jam_pulang']; ?></td>
                  <td><?= $row['lokasi']; ?></td>
                  <td>
                    <span class="badge bg-<?= $row['status']=="Hadir" ? "success" : "danger"; ?>">
                      <?= $row['status']; ?>
                    </span>
                  </td>
                </tr>
              <?php }} else { ?>
                <tr>
                  <td colspan="8">⚠️ Data tidak ditemukan untuk tanggal ini</td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Tombol Export -->
<div class="mt-3">
  <a href="../export/export_pdf.php?tanggal=<?= isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d'); ?>" 
     class="btn btn-primary">📄 Export ke PDF</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>
