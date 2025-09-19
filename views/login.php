<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == "admin") {
        header("Location: dashboard_admin.php");
    } else {
        header("Location: dashboard_pegawai.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Sistem Absensi Pegawai</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="login-container">
  <!-- Bagian kiri -->
  <div class="login-left">
    <img src="../assets/img/gambar1.jpg" alt="Kantor" class="login-img">
    <div class="welcome-text">
      <h3>SELAMAT DATANG</h3>
      <p>Sistem Absensi Pegawai<br><b>Dinas XYZ</b></p>
    </div>
  </div>

  <!-- Bagian kanan -->
  <div class="login-right">
    <div class="login-box">
      <img src="../assets/img/logo distanhorti.jpg" alt="Logo" class="logo">
      <h2>Masuk ke Sistem</h2>
      <form action="../controllers/auth.php" method="POST">
          <div class="form-group">
              <label>Email / Username</label>
              <input type="text" name="username" required placeholder="Masukkan email atau username">
          </div>
          <div class="form-group">
              <label>Password</label>
              <input type="password" name="password" required placeholder="Masukkan password">
          </div>
          <button type="submit" name="login" class="btn-primary">Masuk</button>
      </form>
      <p style="margin-top:10px;">Belum punya akun? <a href="register.php">Daftar</a></p>
    </div>
  </div>
</div>

</body>
</html>
