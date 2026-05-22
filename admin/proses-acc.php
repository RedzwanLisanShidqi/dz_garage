<?php
session_start();
include '../config/koneksi.php';

// Proteksi: Hanya admin yang boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") { 
    header("location:../login.php"); 
    exit;
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // UPDATE STATUS: 
    // 1. status jadi 'verified'
    // 2. notif_dibaca = 0 (Ini yang memicu munculnya titik merah di navbar user)
    $query = mysqli_query($conn, "UPDATE booking SET 
                                    status = 'verified', 
                                    alasan_tolak = NULL,
                                    notif_dibaca = 0 
                                  WHERE id_booking = '$id'");

    if ($query) {
        echo "<script>
                alert('Booking berhasil diverifikasi!'); 
                window.location='manajemen-booking.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal memproses data!'); 
                window.location='manajemen-booking.php';
              </script>";
    }
} else {
    header("Location: manajemen-booking.php");
}
?>