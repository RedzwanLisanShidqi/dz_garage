<?php
session_start();
include '../config/koneksi.php';

// Cek apakah user sudah login, kalau belum tendang ke login
if (!isset($_SESSION['id_user'])) {
    header("location:../login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $id_user      = $_SESSION['id_user'];
    $id_jasa      = mysqli_real_escape_string($koneksi, $_POST['id_jasa']);
    $nama_motor   = mysqli_real_escape_string($koneksi, $_POST['nama_motor']);
    $tgl_booking  = mysqli_real_escape_string($koneksi, $_POST['tgl_booking']); // Format input: YYYY-MM-DD
    
    // 1. GENERATE ID BOOKING UNIK (Contoh: BK-20231027-X821)
    $id_booking   = "BK-" . date('Ymd') . "-" . strtoupper(substr(uniqid(), -4));

    // 2. LOGIKA RESET NOMOR ANTREAN HARIAN
    // Kita ambil tanggalnya saja untuk dicek ke database
    $tanggal_saja = date('Y-m-d', strtotime($tgl_booking));

    // Query mencari nomor antrean tertinggi di tanggal tersebut
    // Menggunakan LIKE karena kolom tgl_booking biasanya bertipe datetime
    $query_cek = mysqli_query($koneksi, "SELECT MAX(no_antrean) as terakhir 
                                         FROM booking 
                                         WHERE tgl_booking LIKE '$tanggal_saja%'");

    $data = mysqli_fetch_assoc($query_cek);
    $antrean_terakhir = $data['terakhir'];

    // Jika belum ada antrean di tanggal itu, set ke 1. Jika ada, tambah 1.
    $no_baru = ($antrean_terakhir == NULL) ? 1 : $antrean_terakhir + 1;

    // 3. PROSES SIMPAN KE TABEL BOOKING
    // Sesuaikan kolom: id_booking, id_user, id_jasa, nama_motor, tgl_booking, no_antrean, status
    $query_simpan = "INSERT INTO booking (id_booking, id_user, id_jasa, nama_motor, tgl_booking, no_antrean, status) 
                     VALUES ('$id_booking', '$id_user', '$id_jasa', '$nama_motor', '$tgl_booking', '$no_baru', 'pending')";

    if (mysqli_query($koneksi, $query_simpan)) {
        // Jika berhasil, tampilkan alert dan arahkan ke halaman riwayat atau index
        echo "<script>
                alert('Berhasil Booking! Nomor Antrean Anda adalah #$no_baru');
                window.location.href='index.php'; 
              </script>";
    } else {
        // Jika gagal, tampilkan pesan error
        echo "<script>
                alert('Gagal Booking: " . mysqli_error($koneksi) . "');
                window.history.back();
              </script>";
    }
} else {
    // Jika file ini diakses tanpa submit form, balikkan ke halaman sebelumnya
    header("location:index.php");
    exit;
}
?>