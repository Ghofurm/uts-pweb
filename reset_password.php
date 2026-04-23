<?php
include 'koneksi.php';

$token = $_GET['token'] ?? '';

if (empty($token)) {
    header("Location: lupa_password.php");
    exit();
}

// Verifikasi token ada di database menggunakan Prepared Statement
$stmt = mysqli_prepare($koneksi, "SELECT username FROM users WHERE reset_token=?");
mysqli_stmt_bind_param($stmt, "s", $token);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_array($result);

if (!$data) {
    echo "<h1>Token Tidak Valid atau Kadaluarsa</h1>";
    echo "<a href='lupa_password.php'>Kembali</a>";
    exit();
}

$username = $data['username'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Set Password Baru</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }

        .card {
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 2px 2px 10px #eee;
        }

        input {
            display: block;
            margin-bottom: 10px;
            padding: 8px;
            width: 250px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        .error {
            color: red;
            font-size: 0.8em;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Password Baru</h2>
        <p style="font-size: 0.9em; color: #666;">Username: <strong><?php echo htmlspecialchars($username); ?></strong></p>

        <?php
        if (isset($_GET['pesan'])) {
            if ($_GET['pesan'] == 'password_tidak_sama') {
                echo '<p class="error">Konfirmasi Password tidak cocok!</p>';
            }
        }
        ?>

        <form action="proses_reset_password.php" method="POST">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
            
            <label>Password Baru</label>
            <input type="password" name="password" placeholder="Masukkan password baru" required>
            
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="konfirmasi_password" placeholder="Ulangi password" required>
            
            <button type="submit">Simpan Password</button>
        </form>
    </div>
</body>

</html>
