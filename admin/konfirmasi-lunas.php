<?php
session_start();
include '../config/koneksi.php';

// 1. Proteksi Admin - Hanya admin yang boleh akses file ini
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

// 2. Cek apakah ada ID yang dikirim melalui URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // =========================================================================
    // UPDATE LOGIKA: Menggunakan struktur baru notif_user = 0 dan notif_admin = 1
    // =========================================================================
    $sql = "UPDATE booking SET 
            status = 'lunas', 
            notif_admin = 1,
            notif_user = 0 
            WHERE id_booking = '$id' AND status = 'menunggu_verifikasi'";
            
    $query = mysqli_query($conn, $sql);

    if ($query && mysqli_affected_rows($conn) > 0) {
        // Jika berhasil, beri notifikasi dan arahkan balik ke manajemen
        echo "<script>
                alert('Berhasil! Pembayaran telah diverifikasi dan status menjadi LUNAS DP.');
                window.location='manajemen-booking.php';
              </script>";
        exit;
    } else {
        // Jika gagal atau ID tidak ditemukan dalam status menunggu_verifikasi
        echo "<script>
                alert('Gagal memverifikasi! Data tidak ditemukan atau status sudah berubah.');
                window.location='manajemen-booking.php';
              </script>";
        exit;
    }
} else {
    // Jika mencoba akses langsung tanpa ID di URL
    header("location:manajemen-booking.php");
    exit;
}
?>