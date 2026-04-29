<?php
include '../config/koneksi.php';

if (isset($_POST['update'])) {
    $id     = $_POST['id_barang'];
    $nama   = $_POST['nama_barang'];
    $kat    = $_POST['kategori'];
    $stok   = $_POST['stok'];
    $harga  = $_POST['harga'];

    $sql = "UPDATE stok_barang SET nama_barang='$nama', kategori='$kat', stok='$stok', harga='$harga' WHERE id_barang='$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Berhasil Update!'); window.location='stok-barang.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>