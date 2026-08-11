<?php
session_start();
include '../config/koneksi.php';

// Proteksi akses admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_barang = mysqli_real_escape_string($conn, $_GET['id']);

    // Hapus data dari tabel stok_barang
    $query = "DELETE FROM stok_barang WHERE id_barang = '$id_barang'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Barang Berhasil Dihapus!'); window.location='stok-barang.php';</script>";
    } else {
        echo "<script>alert('Gagal Menghapus Barang: " . mysqli_error($conn) . "'); window.location='stok-barang.php';</script>";
    }
} else {
    header("location:stok-barang.php");
    exit;
}
?>