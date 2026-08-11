<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Mengambil data dari Railway jika ada, jika tidak ada gunakan data localhost
$host = getenv('MYSQLHOST') ?: "localhost";
$user = getenv('MYSQLUSER') ?: "root";
$pass = getenv('MYSQLPASSWORD') ?: "";
$db   = getenv('MYSQLDATABASE') ?: "db_bengkel_dz";
$port = getenv('MYSQLPORT') ?: "3306";

// Menambahkan parameter port karena Railway biasanya membutuhkannya
$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Wah, koneksi ke database gagal nih: " . mysqli_connect_error());
}
?>