<?php
include '../config/koneksi.php';
$id = $_GET['id'];
if(mysqli_query($conn, "DELETE FROM booking WHERE id_booking = '$id'")) {
    echo "<script>alert('Data Dihapus!'); window.location='manajemen-booking.php';</script>";
}
?>