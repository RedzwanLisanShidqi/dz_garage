<?php
include 'config/koneksi.php';

if (isset($_POST['daftar'])) {
    // Mengamankan inputan string dari SQL Injection
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_wa = mysqli_real_escape_string($conn, $_POST['no_wa']);
    
    // UPGRADE: Mengubah password mentah menjadi Hash MD5/Bcrypt yang aman (60 karakter acak)
    $password_mentah = $_POST['password'];
    $password_hash   = password_hash($password_mentah, PASSWORD_DEFAULT);

    // Cek apakah email sudah terdaftar
    $cek_email = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($cek_email) > 0) {
        echo "<script>alert('Email sudah digunakan!'); window.location='register.php';</script>";
    } else {
        // UPGRADE: Menyimpan $password_hash (bukan $password mentah lagi) ke dalam database
        $query = mysqli_query($conn, "INSERT INTO users (nama, email, password, no_wa, role) 
                                     VALUES ('$nama', '$email', '$password_hash', '$no_wa', 'pelanggan')");
        
        if ($query) {
            echo "<script>alert('Pendaftaran Berhasil! Silakan Login'); window.location='login.php';</script>";
        } else {
            echo "Gagal daftar: " . mysqli_error($conn);
        }
    }
}
?>