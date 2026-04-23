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

// Cek Username/Email sudah ada
$cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' OR email='$email'");
if (mysqli_num_rows($cek) > 0) {
    header("Location: register.php?pesan=username_ada");
    exit();
}

// Hash Password
$password_hashed = password_hash($password, PASSWORD_DEFAULT);

// Simpan ke Database
$query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password_hashed')";

if (mysqli_query($koneksi, $query)) {
    header("Location: login.php?pesan=registrasi_berhasil");
} else {
    header("Location: register.php?pesan=gagal");
}

mysqli_close($koneksi);
?>
