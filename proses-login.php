<?php
session_start();
include 'config/koneksi.php';

if (isset($_POST['login'])) {
    
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; 

    
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    
    if (mysqli_num_rows($query) === 1) {
        $data = mysqli_fetch_assoc($query);
        
        
        if (password_verify($password, $data['password'])) {
            
            
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['nama']    = $data['nama'];
            $_SESSION['role']    = $data['role'];

            if ($data['role'] == "admin") {
                header("location: admin/index.php");
            } else {
                header("location: user/index.php");
            }
            exit; 

        } else {
            echo "<script>alert('Email atau Password salah!'); window.location='login.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Email atau Password salah!'); window.location='login.php';</script>";
        exit;
    }
}
?>