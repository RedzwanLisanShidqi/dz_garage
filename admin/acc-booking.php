<?php
include '../config/koneksi.php';
$id = $_GET['id'];

$query = mysqli_query($conn, "UPDATE booking SET status = 'terverifikasi' WHERE id_booking = '$id'");

if ($query) {
    echo "<script>alert('Booking berhasil diverifikasi! User sekarang bisa melakukan pembayaran.'); window.location='manajemen-booking.php';</script>";
}
?>