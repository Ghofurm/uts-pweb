<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Lupa Password</title>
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
            background-color: #dc3545;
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
        <h2>Reset Password</h2>
        <p style="font-size: 0.9em; color: #666;">Masukkan username untuk mereset password.</p>

        <?php
        if (isset($_GET['pesan'])) {
            if ($_GET['pesan'] == 'user_tidak_ada') {
                echo '<p class="error">Username tidak ditemukan!</p>';
            }
        }
        ?>

        <form action="proses_lupa_password.php" method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>
            <button type="submit">Lanjut</button>
        </form>

        <a href="login.php">Kembali ke Login</a>
    </div>
</body>

</html>
