<?php
include('../config/config.php');

// Password admin yang mau dipakai
$plain_password = "admin123"; 

// Hash password
$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

// Query insert
$sql = "INSERT INTO users (nama, email, password, role, created_at) 
        VALUES ('Administrator', 'admin@absensi.com', '$hashed_password', 'admin', NOW())";

if (mysqli_query($conn, $sql)) {
    echo "✅ Admin berhasil dibuat!<br>";
    echo "Email: admin@absensi.com<br>";
    echo "Password: admin123";
} else {
    echo "❌ Error: " . mysqli_error($conn);
}
?>
