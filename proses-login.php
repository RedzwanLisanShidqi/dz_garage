<?php
session_start();
include 'config/koneksi.php';

if (isset($_POST['login'])) {
    // Amankan input email dari serangan SQL Injection
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; // Password mentah yang diketik user di form login

    // 1. Cari data user berdasarkan EMAIL saja
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    // 2. Cek apakah email tersebut terdaftar di database
    if (mysqli_num_rows($query) === 1) {
        $data = mysqli_fetch_assoc($query);
        
        // 3. Verifikasi password mentah dari form dengan password hash di database
        if (password_verify($password, $data['password'])) {
            
            // JIKA COCOK, SIMPAN DATA USER KE DALAM SESSION
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['nama']    = $data['nama'];
            $_SESSION['role']    = $data['role'];

            // Cek tingkatan hak akses (role)
            if ($data['role'] == "admin") {
                header("location: admin/index.php");
            } else {
                header("location: user/index.php");
            }
            exit; // Menghentikan script setelah redirect

        } else {
            // Jika password-nya salah / tidak cocok
            echo "<script>alert('Email atau Password salah!'); window.location='login.php';</script>";
            exit;
        }
    } else {
        // Jika email-nya tidak ditemukan di database
        echo "<script>alert('Email atau Password salah!'); window.location='login.php';</script>";
        exit;
    }
}
?>