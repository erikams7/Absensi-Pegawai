<?php
include("../config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = "pegawai"; // default role pegawai

    $sql = "INSERT INTO users (nama, email, password, role) 
            VALUES ('$nama','$email','$password','$role')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registrasi berhasil, silakan login'); window.location='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Sistem Absensi Pegawai</title>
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
      <h2>Daftar Akun</h2>
      <form method="POST">
          <div class="form-group">
              <label>Nama Lengkap</label>
              <input type="text" name="nama" required placeholder="Masukkan nama lengkap">
          </div>
          <div class="form-group">
              <label>Email</label>
              <input type="email" name="email" required placeholder="Masukkan email">
          </div>
          <div class="form-group">
              <label>Password</label>
              <input type="password" name="password" required placeholder="Buat password">
          </div>
          <button type="submit" class="btn-primary">Daftar</button>
      </form>
      <p style="margin-top:10px;">Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
  </div>
</div>

</body>
</html>
