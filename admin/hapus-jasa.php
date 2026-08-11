<?php
session_start();
include '../config/koneksi.php';

// 1. PROTEKSI ADMIN (Satpam URL Halaman)
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

// 2. BACKEND LOGIC - PROSES HAPUS DATA
if (isset($_GET['id'])) {
    // Sanitasi ID yang dikirim lewat URL untuk mencegah SQL Injection
    $id_jasa = mysqli_real_escape_string($conn, $_GET['id']);

    // Query untuk menghapus data jasa berdasarkan ID
    $query = "DELETE FROM jasa_servis WHERE id_jasa = '$id_jasa'";

    if (mysqli_query($conn, $query)) {
        // Jika berhasil, muncul alert dan langsung redirect kembali ke halaman utama jasa servis
        echo "<script>
                alert('Paket Jasa Servis Berhasil Dihapus!'); 
                window.location='jasa-servis.php';
              </script>";
    } else {
        // Jika gagal karena relasi database atau error SQL
        echo "<script>
                alert('Gagal Menghapus Data: " . mysqli_error($conn) . "'); 
                window.location='jasa-servis.php';
              </script>";
    }
} else {
    // Jika mencoba akses file langsung tanpa membawa ID di URL
    header("location:jasa-servis.php");
    exit;
}
?>