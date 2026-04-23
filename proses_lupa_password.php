<?php
include 'koneksi.php';

$username = $_POST['username'];

// Cek User menggunakan Prepared Statement
$stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username=?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    // Generate Token
    $token = bin2hex(random_bytes(16));
    
    // Simpan Token ke Database
    $stmt_update = mysqli_prepare($koneksi, "UPDATE users SET reset_token=? WHERE username=?");
    mysqli_stmt_bind_param($stmt_update, "ss", $token, $username);
    mysqli_stmt_execute($stmt_update);
    
    // Redirect ke reset_password dengan token (Simulasi link email)
    header("Location: reset_password.php?token=$token");
} else {
    header("Location: lupa_password.php?pesan=user_tidak_ada");
}

mysqli_close($koneksi);
?>
