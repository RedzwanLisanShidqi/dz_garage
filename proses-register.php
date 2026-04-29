<?php
include 'config/koneksi.php';

if (isset($_POST['daftar'])) {
    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $no_wa    = $_POST['no_wa'];
    $password = $_POST['password']; // Di tahap awal ini kita pakai plain text dulu agar mudah

    // Cek apakah email sudah terdaftar
    $cek_email = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($cek_email) > 0) {
        echo "<script>alert('Email sudah digunakan!'); window.location='register.php';</script>";
    } else {
        // Simpan ke database
        $query = mysqli_query($conn, "INSERT INTO users (nama, email, password, no_wa, role) 
                                     VALUES ('$nama', '$email', '$password', '$no_wa', 'pelanggan')");
        
        if ($query) {
            echo "<script>alert('Pendaftaran Berhasil! Silakan Login'); window.location='login.php';</script>";
        } else {
            echo "Gagal daftar: " . mysqli_error($conn);
        }
    }
}
?>
