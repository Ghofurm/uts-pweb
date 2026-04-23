<?php
include 'koneksi.php';

// Mengambil data yang dikirim dari form login.php
$user_input = $_POST['username'];
$pass_input = $_POST['password'];

// Query User
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$user_input'");
$data  = mysqli_fetch_array($query);

if ($data) {
    // Verifikasi Password Hashed
    if (password_verify($pass_input, $data['password'])) {
        // Jika benar, arahkan ke halaman dashboard (Simulasi)
        echo "<h1>Login Berhasil!</h1>";
        echo "<p>Selamat datang, " . htmlspecialchars($data['username']) . ".</p>";
        echo "<a href='login.php'>Logout</a>";
    } else {
        // Password salah
        header("Location: login.php?pesan=password_salah");
        exit();
    }
} else {
    // Username tidak ditemukan
    header("Location: login.php?pesan=username_salah");
    exit();
}

mysqli_close($koneksi);
?>
