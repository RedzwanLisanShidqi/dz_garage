<?php
include '../config/koneksi.php';
$id = $_GET['id'];

// Ubah status jadi lunas setelah admin cek bank
$query = mysqli_query($conn, "UPDATE booking SET status = 'lunas' WHERE id_booking = '$id'");

if ($query) {
    echo "<script>alert('Pembayaran Berhasil Diverifikasi!'); window.location='manajemen-booking.php';</script>";
}
?>