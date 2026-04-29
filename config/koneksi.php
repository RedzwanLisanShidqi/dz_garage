<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_bengkel_dz";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Wah, koneksi ke database gagal nih: " . mysqli_connect_error());
}
?>
