<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == "admin") {
        header("Location: views/dashboard_admin.php");
    } else {
        header("Location: views/dashboard_pegawai.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Absensi Pegawai</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: Arial, sans-serif;
      background: url("assets/img/gambar1.jpg") no-repeat center center;
      background-size: cover;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
    }
    .container {
      position: relative;
      z-index: 2;
      background: rgba(255, 255, 255, 0.9);
      padding: 40px;
      border-radius: 15px;
      text-align: center;
      width: 400px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    .container img {
      width: 100px;
      margin-bottom: 15px;
    }
    .container h1 {
      margin-bottom: 10px;
      font-size: 24px;
      color: #333;
    }
    .container p {
      margin-bottom: 25px;
      color: #555;
    }
    .btn {
      display: inline-block;
      padding: 10px 25px;
      margin: 5px;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
    }
    .btn-login {
      background: #28a745;
      color: white;
      border: none;
    }
    .btn-login:hover {
      background: #218838;
    }
    .btn-register {
      background: #007bff;
      color: white;
      border: none;
    }
    .btn-register:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>

<div class="overlay"></div>

<div class="container">
  <img src="assets/img/logo distanhorti.jpg" alt="Logo">
  <h1>Sistem Absensi Pegawai</h1>
  <p>Silakan login atau daftar untuk melanjutkan</p>
  <a href="views/login.php" class="btn btn-login">Login</a>
  <a href="views/register.php" class="btn btn-register">Register</a>
</div>

</body>
</html>
