<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php"); exit;
}

if (isset($_POST['id_booking'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id_booking']);
    $alasan = mysqli_real_escape_string($conn, $_POST['alasan']);

    // Set status 'rejected', simpan alasan, notif user nyala
    $query = "UPDATE booking SET 
              status = 'rejected', 
              alasan_tolak = '$alasan',
              no_antrean = NULL, 
              notif_admin = 0,
              notif_user = 0 
              WHERE id_booking = '$id'";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Booking ditolak. Notif penolakan dikirim ke user.'); window.location='manajemen-booking.php';</script>";
    } else {
        echo "<script>alert('Gagal.'); window.location='manajemen-booking.php';</script>";
    }
} else {
    header("location:manajemen-booking.php");
}
?>