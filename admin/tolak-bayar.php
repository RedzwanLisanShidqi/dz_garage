<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php"); exit;
}

// Ubah tangkapan jadi POST agar bisa nyelipin alasan penolakan
if (isset($_POST['id_booking'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id_booking']);
    $alasan = mysqli_real_escape_string($conn, $_POST['alasan']);

    $cek = mysqli_query($conn, "SELECT bukti_bayar FROM booking WHERE id_booking = '$id'");
    $data = mysqli_fetch_assoc($cek);
    
    if ($data['bukti_bayar'] && file_exists("../assets/img/" . $data['bukti_bayar'])) {
        unlink("../assets/img/" . $data['bukti_bayar']);
    }

    // Set ke 'rejected' (Sesuai request) dan kasih alasan
    $query = "UPDATE booking SET 
              status = 'rejected', 
              alasan_tolak = '$alasan',
              bukti_bayar = NULL, 
              total_bayar = 0, 
              no_antrean = NULL,
              notif_admin = 0,
              notif_user = 0 
              WHERE id_booking = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Bukti pembayaran ditolak. User akan diberitahu.'); window.location='manajemen-booking.php';</script>";
    } else {
        echo "<script>alert('Gagal.'); window.location='manajemen-booking.php';</script>";
    }
} else {
    header("location:manajemen-booking.php");
}
?>