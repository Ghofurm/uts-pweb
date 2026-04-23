<?php
include 'koneksi.php';

$token = $_POST['token'];
$password = $_POST['password'];
$konfirmasi_password = $_POST['konfirmasi_password'];

// Validasi Password
if ($password !== $konfirmasi_password) {
    header("Location: reset_password.php?token=$token&pesan=password_tidak_sama");
    exit();
}

// Hash Password Baru
$password_hashed = password_hash($password, PASSWORD_DEFAULT);

// Update Database menggunakan Prepared Statement (Berdasarkan Token)
$stmt = mysqli_prepare($koneksi, "UPDATE users SET password=?, reset_token=NULL WHERE reset_token=?");
mysqli_stmt_bind_param($stmt, "ss", $password_hashed, $token);

if (mysqli_stmt_execute($stmt)) {
    // Cek apakah ada baris yang terupdate
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        header("Location: login.php?pesan=reset_berhasil");
    } else {
        echo "Token tidak valid atau sudah digunakan.";
    }
} else {
    echo "Error: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>
