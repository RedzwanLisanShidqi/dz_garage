<?php
include 'config/koneksi.php';

if (isset($_POST['daftar'])) {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_wa = mysqli_real_escape_string($conn, $_POST['no_wa']);
    
    $password_mentah = $_POST['password'];
    $password_hash   = password_hash($password_mentah, PASSWORD_DEFAULT);

    $cek_email = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($cek_email) > 0) {
        echo "<script>alert('Email sudah digunakan!'); window.location='register.php';</script>";
    } else {
        $query = mysqli_query($conn, "INSERT INTO users (nama, email, password, no_wa, role) 
                                     VALUES ('$nama', '$email', '$password_hash', '$no_wa', 'pelanggan')");
        
        if ($query) {
            echo "<script>alert('Pendaftaran Berhasil! Silakan Login'); window.location='halaman-utama.php';</script>";
        } else {
            echo "Gagal daftar: " . mysqli_error($conn);
        }
    }
}
?>