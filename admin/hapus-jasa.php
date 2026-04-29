<?php
include '../config/koneksi.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM jasa_servis WHERE id_jasa = '$id'");
header("location:jasa-servis.php");
?>