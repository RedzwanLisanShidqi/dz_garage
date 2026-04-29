<?php
include '../config/koneksi.php';

$id = $_GET['id'];

// Ambil nama file gambar dulu sebelum datanya dihapus
$data = mysqli_query($conn, "SELECT gambar FROM barang WHERE id_barang = '$id'");
$row = mysqli_fetch_assoc($data);
$foto = $row['gambar'];

// Hapus file di folder assets/img
if (file_exists("../assets/img/$foto")) {
    unlink("../assets/img/$foto");
}

// Hapus data di database
mysqli_query($conn, "DELETE FROM barang WHERE id_barang = '$id'");

header("location:stok-barang.php");
?>