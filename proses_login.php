<?php
include 'koneksi.php';

// Mengambil data yang dikirim dari form login.php
$user_input = $_POST['username'];
$pass_input = $_POST['password'];

// Query User menggunakan Prepared Statement
$stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username=?");
mysqli_stmt_bind_param($stmt, "s", $user_input);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_array($result);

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
