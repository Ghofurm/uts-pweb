<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Halaman Registrasi</title>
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
            background-color: #28a745;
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

        .success {
            color: green;
            font-size: 0.8em;
            margin-bottom: 10px;
        }

        a {
            display: block;
            margin-top: 15px;
            text-align: center;
            font-size: 0.9em;
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Registrasi User</h2>

        <?php
        if (isset($_GET['pesan'])) {
            $pesan = $_GET['pesan'];
            if ($pesan == 'password_tidak_sama') {
                echo '<p class="error">Konfirmasi Password tidak cocok!</p>';
            } elseif ($pesan == 'username_ada') {
                echo '<p class="error">Username atau Email sudah terdaftar!</p>';
            } elseif ($pesan == 'gagal') {
                echo '<p class="error">Terjadi kesalahan, coba lagi.</p>';
            } elseif ($pesan == 'username_kepanjangan') {
                echo '<p class="error">Username maksimal 50 karakter!</p>';
            } elseif ($pesan == 'email_kepanjangan') {
                echo '<p class="error">Email maksimal 100 karakter!</p>';
            }
        }
        ?>

        <form action="proses_register.php" method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" maxlength="50" required>
            
            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" maxlength="100" required>
            
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
            
            <label>Konfirmasi Password</label>
            <input type="password" name="konfirmasi_password" placeholder="Ulangi password" required>
            
            <button type="submit">Daftar Sekarang</button>
        </form>

        <a href="login.php">Sudah punya akun? Login di sini</a>
    </div>
</body>

</html>
