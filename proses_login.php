<?php
// Mengambil data yang dikrim dari form login.php
$user_input = $_POST['username'];
$pass_input = $_POST['password'];

// Data loginyang benar (Simulasi data dari database)
$username_benar = "admin";
$password_benar = "1234";

// Validasi
if ($user_input == $username_benar && $pass_input == $password_benar) {
    // Jika benar, arahkan ke halaman dashboard
    echo "<h1>Login Berhasil!</h1>";
    echo "<p>Selamat datang, " . htmlspecialchars($user_input) . ".</p>";
    echo "<a href='login.php'>Logout</a>";
} else {
    // Tentukan pesan kesalahan yang spesifik
    if ($user_input != $username_benar && $pass_input != $password_benar) {
        $error_type = "keduanya_salah";
    } elseif ($user_input != $username_benar) {
        $error_type = "username_salah";
    } else {
        $error_type = "password_salah";
    }
   
    // Jika salah, kembalikan ke halaman login dengan pesan error via GET
    header("Location: login.php?pesan=" . $error_type);
    exit();
}
?>
