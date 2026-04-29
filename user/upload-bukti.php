<?php
include '../config/koneksi.php';
if (isset($_POST['upload'])) {
    $id = $_POST['id_booking'];
    $nama_file = $_FILES['bukti']['name'];
    $tmp_name = $_FILES['bukti']['tmp_name'];
    $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
    $nama_baru = "BUKTI-$id-" . time() . ".$ekstensi";
    
    if (move_uploaded_file($tmp_name, '../assets/img/' . $nama_baru)) {
        // Status diubah ke menunggu_verifikasi agar admin bisa cek dulu
        mysqli_query($conn, "UPDATE booking SET bukti_bayar = '$nama_baru', status = 'menunggu_verifikasi' WHERE id_booking = '$id'");
        echo "<script>alert('Bukti terkirim! Mohon tunggu admin mengecek pembayaran Anda.'); window.location='status-booking.php';</script>";
    }
}
?>