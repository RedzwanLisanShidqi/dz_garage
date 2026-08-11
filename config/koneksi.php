<?php
// Mengambil data dari Railway jika ada, jika tidak ada gunakan data localhost
$host = getenv('MYSQLHOST') ?: "localhost";
$user = getenv('MYSQLUSER') ?: "root";
$pass = getenv('MYSQLPASSWORD') ?: "";
$db   = getenv('MYSQLDATABASE') ?: "db_bengkel_dz";
$port = getenv('MYSQLPORT') ?: "3306";

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Wah, koneksi ke database gagal nih: " . mysqli_connect_error());
}

// Tambahkan baris ini untuk mematikan mode strict "ONLY_FULL_GROUP_BY" di server Railway
mysqli_query($conn, "SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
?>