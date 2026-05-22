<?php
include '../config/koneksi.php';

// Cek apakah data dikirim melalui metode POST
if (isset($_POST['id_booking']) && isset($_POST['alasan_tolak'])) {
    
    // Ambil data dan amankan dari SQL Injection
    $id = mysqli_real_escape_string($conn, $_POST['id_booking']);
    $alasan = mysqli_real_escape_string($conn, $_POST['alasan_tolak']);

    // Perintah SQL: Update status menjadi rejected dan simpan alasannya
    $query = "UPDATE booking SET 
              status = 'rejected', 
              alasan_tolak = '$alasan' 
              WHERE id_booking = '$id'";

    if (mysqli_query($conn, $query)) {
        // Notifikasi berhasil dan balik ke halaman manajemen
        echo "<script>
                alert('Booking telah ditolak. Alasan penolakan berhasil disimpan.'); 
                window.location='manajemen-booking.php';
              </script>";
    } else {
        // Notifikasi jika gagal
        echo "<script>
                alert('Gagal memproses penolakan: " . mysqli_error($conn) . "'); 
                window.location='manajemen-booking.php';
              </script>";
    }
} else {
    // Jika mencoba akses file langsung tanpa form, arahkan kembali
    header("Location: manajemen-booking.php");
    exit();
}
?>