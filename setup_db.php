<?php
$host = "localhost";
$user = "root";
$pass = "";

$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Create Database
$sql = "CREATE DATABASE IF NOT EXISTS pweb_uts";
if (mysqli_query($conn, $sql)) {
    echo "Database pweb_uts berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error creating database: " . mysqli_error($conn) . "<br>";
}

mysqli_select_db($conn, "pweb_uts");

// Create Table Users
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    reset_token VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    echo "Tabel users berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error creating table: " . mysqli_error($conn) . "<br>";
}

// Migrasi Database: Tambahkan kolom reset_token jika belum ada
$check_column = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'reset_token'");
if (mysqli_num_rows($check_column) == 0) {
    $alter_sql = "ALTER TABLE users ADD COLUMN reset_token VARCHAR(100) NULL";
    if (mysqli_query($conn, $alter_sql)) {
        echo "Kolom reset_token berhasil ditambahkan ke tabel users.<br>";
    } else {
        echo "Error menambahkan kolom: " . mysqli_error($conn) . "<br>";
    }
}

mysqli_close($conn);
?>
