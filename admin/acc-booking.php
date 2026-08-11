<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    $query = mysqli_query($conn, "UPDATE booking SET 
                                    status = 'verified', 
                                    no_antrean = NULL,
                                    alasan_tolak = NULL,
                                    notif_admin = 0,
                                    notif_user = 0 
                                  WHERE id_booking = '$id'");

    if ($query) {
        echo "<script>
                alert('Booking di-ACC! User akan diminta bayar DP.'); 
                window.location='manajemen-booking.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal: " . mysqli_error($conn) . "'); 
                window.location='manajemen-booking.php';
              </script>";
    }
} else {
    header("Location: manajemen-booking.php");
    exit;
}
?>