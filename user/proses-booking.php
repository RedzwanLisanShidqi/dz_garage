<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['submit_booking'])) {
    $id_user      = $_SESSION['id_user'];
    $id_jasa      = mysqli_real_escape_string($conn, $_POST['id_jasa']);
    $nama_motor   = mysqli_real_escape_string($conn, $_POST['nama_motor']);
    $tgl_booking  = mysqli_real_escape_string($conn, $_POST['tgl_booking']);
    
    $id_booking   = "BK-" . date('Ymd', strtotime($tgl_booking)) . "-" . strtoupper(substr(uniqid(), -4));
    $tgl_cek      = date('Y-m-d', strtotime($tgl_booking));

    // 1. AMBIL DATA JASA (Harga dan Nama untuk pengecekan tipe)
    $query_jasa = mysqli_query($conn, "SELECT nama_jasa, harga FROM jasa_servis WHERE id_jasa = '$id_jasa'");
    $data_jasa  = mysqli_fetch_assoc($query_jasa);
    $harga_asli = $data_jasa['harga'];
    $nama_jasa  = $data_jasa['nama_jasa'];

    // 2. LOGIKA PERHITUNGAN KHUSUS
    // Jika nama jasa mengandung kata 'booking', maka bayar FULL (100%)
    if (strpos(strtolower($nama_jasa), 'booking') !== false) {
        $nominal_final = $harga_asli; 
        $pesan_tambahan = "Harap lakukan pembayaran LUNAS untuk jasa booking ini.";
    } else {
        // Jika jasa servis biasa, bayar DP 25%
        $nominal_final = $harga_asli * 0.25;
        $pesan_tambahan = "Silahkan bayar DP 25% untuk mendapatkan antrean.";
    }

    // Ambil No Antrean
    $query_antrean = mysqli_query($conn, "SELECT MAX(no_antrean) as terakhir 
                                          FROM booking 
                                          WHERE tgl_booking LIKE '$tgl_cek%'");
    $row = mysqli_fetch_assoc($query_antrean);
    $antrean_terakhir = $row['terakhir'];

    $no_baru = ($antrean_terakhir == NULL) ? 1 : $antrean_terakhir + 1;

    // 3. MASUKKAN KE QUERY dengan nominal yang sudah disesuaikan
    $sql = "INSERT INTO booking (id_booking, id_user, id_jasa, nama_motor, tgl_booking, no_antrean, total_bayar, status) 
            VALUES ('$id_booking', '$id_user', '$id_jasa', '$nama_motor', '$tgl_booking', '$no_baru', '$nominal_final', 'pending')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Booking Berhasil! $pesan_tambahan');
                window.location.href='status-booking.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>