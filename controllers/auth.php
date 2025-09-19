<?php
session_start();
include('../config/config.php');

if (isset($_POST['login'])) {
    $login    = mysqli_real_escape_string($conn, $_POST['username']); // bisa email atau nama
    $password = $_POST['password'];

    // Query cek user berdasarkan email atau nama
    $sql    = "SELECT * FROM users WHERE email='$login' OR nama='$login' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Verifikasi password dengan hash
        if (password_verify($password, $user['password'])) {
            // Simpan data ke session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];

            // Arahkan ke dashboard sesuai role
            if ($user['role'] === "admin") {
                header("Location: ../views/dashboard_admin.php");
            } else {
                header("Location: ../views/dashboard_pegawai.php");
            }
            exit;
        } else {
            echo "<script>alert('❌ Password salah!'); window.location='../views/login.php';</script>";
        }
    } else {
        echo "<script>alert('❌ Email/Username tidak ditemukan!'); window.location='../views/login.php';</script>";
    }
} else {
    header("Location: ../views/login.php");
    exit;
}
