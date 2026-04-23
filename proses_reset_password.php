<?php
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];
$konfirmasi_password = $_POST['konfirmasi_password'];

// Validasi Password
if ($password !== $konfirmasi_password) {
    header("Location: reset_password.php?username=$username&pesan=password_tidak_sama");
    exit();
}

// Hash Password Baru
$password_hashed = password_hash($password, PASSWORD_DEFAULT);

// Update Database
$query = "UPDATE users SET password='$password_hashed' WHERE username='$username'";

if (mysqli_query($koneksi, $query)) {
    header("Location: login.php?pesan=reset_berhasil");
} else {
    echo "Error: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>
