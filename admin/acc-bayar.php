<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php"); exit;
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);


    $data_b = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tgl_booking FROM booking WHERE id_booking = '$id'"));
    $tgl = $data_b['tgl_booking'];

    $sql_cek = "SELECT MAX(no_antrean) as max_antrean FROM booking WHERE tgl_booking = '$tgl' AND status = 'lunas'";
    $query_cek = mysqli_query($conn, $sql_cek);
    $row_cek = mysqli_fetch_assoc($query_cek);
    $next_antrean = ($row_cek['max_antrean'] ?? 0) + 1;

    $update_sql = "UPDATE booking SET 
                   status = 'lunas', 
                   no_antrean = $next_antrean, 
                   notif_user = 0 
                   WHERE id_booking = '$id'";

    if (mysqli_query($conn, $update_sql)) {
        echo "<script>
                alert('Berhasil! Nomor Antrean diberikan: #$next_antrean'); 
                window.location='manajemen-booking.php';
              </script>";
    } else {
        echo "Error Update: " . mysqli_error($conn);
    }
}
?>