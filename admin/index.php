<?php
session_start();
if ($_SESSION['role'] != "admin") { 
    header("location:../login.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - DZ GARAGE</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container">
        <h3>Selamat Datang, Admin DZ Garage!</h3>
        <p>Gunakan menu di bawah untuk mengelola operasional bengkel.</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
            <a href="manajemen-booking.php" class="card" style="text-align: center; text-decoration: none; color: inherit;">
                <h1 style="font-size: 40px;">📅</h1>
                <h4>List Booking</h4>
            </a>
            <a href="stok-barang.php" class="card" style="text-align: center; text-decoration: none; color: inherit;">
                <h1 style="font-size: 40px;">📦</h1>
                <h4>Stok Barang</h4>
            </a>
            <a href="jasa-servis.php" class="card" style="text-align: center; text-decoration: none; color: inherit;">
                <h1 style="font-size: 40px;">🛠️</h1>
                <h4>Jasa Servis</h4>
            </a>
            <a href="laporan.php" class="card" style="text-align: center; text-decoration: none; color: inherit;">
                <h1 style="font-size: 40px;">💰</h1>
                <h4>Laporan Cuan</h4>
            </a>
        </div>
    </div>
</body>
</html>