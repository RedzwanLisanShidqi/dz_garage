<?php
session_start();
include '../config/koneksi.php';

// 1. Proteksi Keamanan: Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    echo "<script>
        alert('Sesi Anda habis, silakan login kembali!'); 
        window.location.href='../login.php';
    </script>";
    exit;
}

// 2. Cek apakah ada parameter ID booking yang dikirim lewat URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    // Mengamankan data ID berupa String
    $id_booking = mysqli_real_escape_string($conn, $_GET['id']);
    $id_user_login = $_SESSION['id_user'];

    // 3. Verifikasi Keamanan: Pastikan data tersebut benar milik user yang login
    $cek_booking = mysqli_query($conn, "SELECT status FROM booking WHERE id_booking = '$id_booking' AND id_user = '$id_user_login'");

    if (mysqli_num_rows($cek_booking) === 1) {
        $data = mysqli_fetch_assoc($cek_booking);
        
        // Memastikan pengecekan tidak sensitif huruf besar/kecil (case-insensitive)
        $status_sekarang = strtolower($data['status']); 

        // Aturan: Hanya status 'ditolak' atau 'rejected' yang boleh dihapus
        if ($status_sekarang == 'ditolak' || $status_sekarang == 'rejected') {
            
            // Jalankan perintah hapus
            $query_hapus = mysqli_query($conn, "DELETE FROM booking WHERE id_booking = '$id_booking'");

            if ($query_hapus) {
                // Menggunakan JavaScript redirect untuk menghindari ERR_TOO_MANY_REDIRECTS
                echo "<script>
                    alert('Riwayat booking berhasil dihapus!'); 
                    window.location.href='status-booking.php';
                </script>";
                exit;
            } else {
                echo "<script>
                    alert('Gagal menghapus data dari database!'); 
                    window.location.href='status-booking.php';
                </script>";
                exit;
            }

        } else {
            echo "<script>
                alert('Booking yang sedang aktif tidak boleh dihapus!'); 
                window.location.href='status-booking.php';
            </script>";
            exit;
        }

    } else {
        echo "<script>
            alert('Data tidak ditemukan atau Anda tidak memiliki akses!'); 
            window.location.href='status-booking.php';
        </script>";
        exit;
    }
} else {
    // Jika tidak ada ID, langsung amankan ke halaman status menggunakan JS
    echo "<script>window.location.href='status-booking.php';</script>";
    exit;
}
?>