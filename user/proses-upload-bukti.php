<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['upload'])) {
    $id_booking = $_POST['id_booking'];
    
    // Konfigurasi Upload
    $nama_file   = $_FILES['bukti_bayar']['name'];
    $ukuran_file = $_FILES['bukti_bayar']['size'];
    $error       = $_FILES['bukti_bayar']['error'];
    $tmp_name    = $_FILES['bukti_bayar']['tmp_name'];

    // 1. Cek apakah ada file yang diupload
    if ($error === 4) {
        echo "<script>alert('Pilih file terlebih dahulu!'); window.location='status-booking.php';</script>";
        exit;
    }

    // 2. Cek apakah yang diupload adalah gambar (jpg, jpeg, png)
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiFile  = explode('.', $nama_file);
    $ekstensiFile  = strtolower(end($ekstensiFile));

    if (!in_array($ekstensiFile, $ekstensiValid)) {
        echo "<script>alert('Yang anda upload bukan gambar (Gunakan JPG/PNG)!'); window.location='status-booking.php';</script>";
        exit;
    }

    // 3. Cek ukuran file (maksimal 2MB)
    if ($ukuran_file > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar (Maks 2MB)!'); window.location='status-booking.php';</script>";
        exit;
    }

    // 4. Generate nama file baru agar tidak bentrok
    $namaFileBaru = "bukti-" . $id_booking . "-" . time() . "." . $ekstensiFile;

    // 5. Pindahkan file ke folder assets/img
    if (move_uploaded_file($tmp_name, '../assets/img/' . $namaFileBaru)) {
        
        // 6. Update database: simpan bukti bayar, ubah status, triggger notif admin
        $sql = "UPDATE booking SET 
                bukti_bayar = '$namaFileBaru', 
                status = 'menunggu_verifikasi',
                notif_admin = 1,
                notif_user = 1 
                WHERE id_booking = '$id_booking'";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Bukti berhasil dikirim! Menunggu verifikasi admin.'); window.location='status-booking.php';</script>";
        } else {
            echo "Error Database: " . mysqli_error($conn);
        }

    } else {
        echo "<script>alert('Gagal mengupload gambar ke server.'); window.location='status-booking.php';</script>";
    }
}
?>