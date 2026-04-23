<?php
include 'koneksi.php';

$username = $_POST['username'];
$email    = $_POST['email'];
$password = $_POST['password'];
$konfirmasi_password = $_POST['konfirmasi_password'];

// Validasi Password
if ($password !== $konfirmasi_password) {
    header("Location: register.php?pesan=password_tidak_sama");
    exit();
}

// Validasi Panjang Karakter
if (strlen($username) > 50) {
    header("Location: register.php?pesan=username_kepanjangan");
    exit();
}

if (strlen($email) > 100) {
    header("Location: register.php?pesan=email_kepanjangan");
    exit();
}

// Cek Username/Email sudah ada menggunakan Prepared Statement
$stmt_cek = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username=? OR email=?");
mysqli_stmt_bind_param($stmt_cek, "ss", $username, $email);
mysqli_stmt_execute($stmt_cek);
$cek = mysqli_stmt_get_result($stmt_cek);

if (mysqli_num_rows($cek) > 0) {
    header("Location: register.php?pesan=username_ada");
    exit();
}

// Hash Password
$password_hashed = password_hash($password, PASSWORD_DEFAULT);

// Simpan ke Database menggunakan Prepared Statement
$stmt_insert = mysqli_prepare($koneksi, "INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt_insert, "sss", $username, $email, $password_hashed);

if (mysqli_stmt_execute($stmt_insert)) {
    header("Location: login.php?pesan=registrasi_berhasil");
} else {
    header("Location: register.php?pesan=gagal");
}

mysqli_close($koneksi);
?>
