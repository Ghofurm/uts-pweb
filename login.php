<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Halaman Login Praktikum</title>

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
            width: 200px;
        }

        button {
            width: 100%;
            padding: 8px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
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

        <h2>Login User</h2>

        <?php
        if (isset($_GET['pesan'])) {
            $pesan = $_GET['pesan'];
            if ($pesan == 'username_salah') {
                echo '<p class="error">Username Salah!</p>';
            } elseif ($pesan == 'password_salah') {
                echo '<p class="error">Password Salah!</p>';
            } elseif ($pesan == 'keduanya_salah') {
                echo '<p class="error">Username dan Password Salah!</p>';
            } elseif ($pesan == 'registrasi_berhasil') {
                echo '<p class="success" style="color: green;">Registrasi Berhasil! Silakan Login.</p>';
            } elseif ($pesan == 'reset_berhasil') {
                echo '<p class="success" style="color: green;">Password berhasil diubah!</p>';
            }
        }
        ?>

        <form action="proses_login.php" method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
            <button type="submit">Masuk</button>
        </form>

        <div style="margin-top: 15px; text-align: center; font-size: 0.9em;">
            <a href="register.php" style="color: #28a745; text-decoration: none;">Daftar Akun Baru</a> | 
            <a href="lupa_password.php" style="color: #dc3545; text-decoration: none;">Lupa Password?</a>
        </div>

    </div>
</body>

</html>