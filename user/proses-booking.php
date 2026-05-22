<?php
session_start();
include '../config/koneksi.php';

// Proteksi Pelanggan
if (!isset($_SESSION['role']) || $_SESSION['role'] != "pelanggan") { 
    header("location:../login.php"); 
    exit;
}

if (isset($_POST['submit_booking'])) {
    $id_user     = $_SESSION['id_user'];
    $id_jasa     = mysqli_real_escape_string($conn, $_POST['id_jasa']);
    $nama_motor  = mysqli_real_escape_string($conn, $_POST['nama_motor']);
    $tgl_booking = mysqli_real_escape_string($conn, $_POST['tgl_booking']);
    
    // Ambil data layanan
    $query_jasa = mysqli_query($conn, "SELECT * FROM jasa_servis WHERE id_jasa = '$id_jasa'");
    $data_jasa  = mysqli_fetch_assoc($query_jasa);
    
    if (!$data_jasa) {
        echo "<script>alert('Layanan tidak ditemukan!'); window.location.href='index.php';</script>";
        exit;
    }

    $total_bayar = 0; // Default awal 0 karena belum transfer uang

    // Generate ID Booking otomatis (Contoh: BK-20260522001)
    $tanggal_sekarang = date('Ymd');
    $query_id = mysqli_query($conn, "SELECT id_booking FROM booking WHERE id_booking LIKE 'BK-$tanggal_sekarang%' ORDER BY id_booking DESC LIMIT 1");
    if (mysqli_num_rows($query_id) > 0) {
        $row_id = mysqli_fetch_assoc($query_id);
        $last_id = $row_id['id_booking'];
        $urutan = (int)substr($last_id, -3);
        $urutan++;
    } else {
        $urutan = 1;
    }
    $id_booking = "BK-" . $tanggal_sekarang . sprintf("%03d", $urutan);

    $status = "pending";
    
    // PERUBAHAN: notif_admin diset 1 (Ada notif baru), no_antrean tidak diisi (otomatis NULL di database)
    $sql_insert = "INSERT INTO booking (id_booking, id_user, id_jasa, nama_motor, tgl_booking, status, total_bayar, alasan_tolak, notif_admin, notif_user) 
                   VALUES ('$id_booking', '$id_user', '$id_jasa', '$nama_motor', '$tgl_booking', '$status', '$total_bayar', '', 1, 0)";

    if (mysqli_query($conn, $sql_insert)) {
        echo "<script>
                alert('🚀 Booking berhasil diajukan! Menunggu persetujuan (ACC) dari Admin.');
                window.location.href='status-booking.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengajukan booking: " . mysqli_error($conn) . "');
                window.location.href='index.php';
              </script>";
    }
} else {
    header("location:index.php");
    exit;
}
?>