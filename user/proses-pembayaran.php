<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['upload'])) {
    $id_booking  = mysqli_real_escape_string($conn, $_POST['id_booking']);
    $bayar_baru  = (int)$_POST['total_bayar']; // Nilai input hidden (DP atau Sisa)
    
    $direktori = "../assets/img/";
    if (!is_dir($direktori)) { mkdir($direktori, 0755, true); }

    $file_nama     = $_FILES['bukti_bayar']['name'];
    $file_tmp      = $_FILES['bukti_bayar']['tmp_name'];
    $file_ekstensi = strtolower(pathinfo($file_nama, PATHINFO_EXTENSION));
    
    $nama_baru = "BUKTI-" . $id_booking . "-" . time() . "." . $file_ekstensi;
    $target_file = $direktori . $nama_baru;
    $ekstensi_izin = array('jpg', 'jpeg', 'png');

    if (in_array($file_ekstensi, $ekstensi_izin)) {
        if (move_uploaded_file($file_tmp, $target_file)) {
            
            // LOGIKA PENTING: total_bayar = total_bayar + $bayar_baru
            // Jadi DP + Pelunasan akan terakumulasi di database
            // FIX: notif_admin diset 1 agar pop-up di admin langsung menyala
            // notif_user diset 1 agar user tidak memancing notif untuk dirinya sendiri
            $query = "UPDATE booking SET 
                      bukti_bayar = '$nama_baru', 
                      total_bayar = total_bayar + '$bayar_baru', 
                      status = 'menunggu_verifikasi',
                      notif_admin = 1,
                      notif_user = 1 
                      WHERE id_booking = '$id_booking'";

            if (mysqli_query($conn, $query)) {
                echo "<script>
                        alert('Bukti pembayaran berhasil dikirim! Mohon tunggu verifikasi admin.');
                        window.location='status-booking.php';
                      </script>";
            } else {
                echo "<script>alert('Gagal update database.'); window.history.back();</script>";
            }
        } else {
            echo "<script>alert('Gagal upload file.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Format file salah! Gunakan JPG, JPEG, atau PNG.'); window.history.back();</script>";
    }
} else {
    header("location:status-booking.php");
}
?>