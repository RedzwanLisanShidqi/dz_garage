<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['upload'])) {
    // Gunakan real_escape_string untuk keamanan
    $id_booking  = mysqli_real_escape_string($conn, $_POST['id_booking']);
    $total_bayar = mysqli_real_escape_string($conn, $_POST['total_bayar']); 
    
    // Konfigurasi Upload Gambar
    $direktori     = "../assets/img/";
    
    // Cek apakah direktori ada, jika tidak buat foldernya
    if (!is_dir($direktori)) {
        mkdir($direktori, 0755, true);
    }

    $file_nama     = $_FILES['bukti_bayar']['name'];
    $file_tmp      = $_FILES['bukti_bayar']['tmp_name'];
    $file_ekstensi = strtolower(pathinfo($file_nama, PATHINFO_EXTENSION));
    
    // Rename file agar unik dan aman dari karakter aneh
    $nama_baru = "DP-" . $id_booking . "-" . time() . "." . $file_ekstensi;
    $target_file = $direktori . $nama_baru;

    // List ekstensi yang diperbolehkan
    $ekstensi_izin = array('jpg', 'jpeg', 'png');

    if (in_array($file_ekstensi, $ekstensi_izin)) {
        // Proses pindah file
        if (move_uploaded_file($file_tmp, $target_file)) {
            
            // Update database: status menjadi 'menunggu_verifikasi'
            // total_bayar berisi nominal DP 25%
            $query = "UPDATE booking SET 
                      bukti_bayar = '$nama_baru', 
                      total_bayar = '$total_bayar', 
                      status = 'menunggu_verifikasi' 
                      WHERE id_booking = '$id_booking'";

            if (mysqli_query($conn, $query)) {
                echo "<script>
                        alert('Bukti DP Berhasil Dikirim! Admin akan segera memverifikasi pesanan Anda.');
                        window.location='status-booking.php';
                      </script>";
            } else {
                echo "<script>
                        alert('Gagal memperbarui data transaksi.');
                        window.history.back();
                      </script>";
            }
        } else {
            echo "<script>
                    alert('Gagal mengupload gambar. Pastikan folder assets/img dapat ditulis (writable).');
                    window.history.back();
                  </script>";
        }
    } else {
        echo "<script>
                alert('Format tidak didukung! Gunakan JPG, JPEG, atau PNG.');
                window.history.back();
              </script>";
    }
} else {
    header("location:status-booking.php");
}
?>