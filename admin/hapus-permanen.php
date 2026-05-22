<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Logika keamanan: hanya hapus yang sudah lunas atau ditolak
    $query = mysqli_query($conn, "DELETE FROM booking WHERE id_booking = '$id' AND (status = 'lunas' OR status = 'rejected')");

    if ($query) {
        echo "<script>alert('Data booking berhasil dihapus!'); window.location='manajemen-booking.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data.'); window.location='manajemen-booking.php';</script>";
    }
} else {
    header("Location: manajemen-booking.php");
}
?>