<?php
session_start();
include '../config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") { 
    header("location:../login.php"); 
    exit; 
}

$id = $_GET['id'];

// Query JOIN lengkap untuk mendapatkan data user, jasa, dan booking
$query = mysqli_query($conn, "SELECT booking.*, jasa_servis.nama_jasa, jasa_servis.harga as harga_paket, users.nama, users.no_wa 
                              FROM booking 
                              JOIN jasa_servis ON booking.id_jasa = jasa_servis.id_jasa 
                              JOIN users ON booking.id_user = users.id_user 
                              WHERE id_booking = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='manajemen-booking.php';</script>";
    exit;
}

// Logika penyesuaian total tampilan (Jika total_bayar 0, ambil dari harga paket)
$total_tampil = ($data['total_bayar'] > 0) ? $data['total_bayar'] : $data['harga_paket'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Detail Booking Pelanggan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .badge-status {
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            color: #fff;
            background: #2ecc71; /* Admin menggunakan aksen hijau */
        }
    </style>
</head>
<body>
    <div class="container" style="max-width: 500px; margin-top: 50px;">
        <div class="card" style="border-top: 5px solid #2ecc71; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h3 style="text-align: center; margin-bottom: 5px;">Detail Booking Pelanggan</h3>
            <p style="text-align: center; color: #888; font-size: 13px; margin-top: 0;">Panel Manajemen DZ GARAGE</p>
            <hr style="opacity: 0.1; margin: 15px 0;">
            
            <div style="text-align: center; margin-bottom: 20px;">
                <small style="color: #888; text-transform: uppercase; letter-spacing: 1px;">Nomor Antrean Hari Ini</small>
                <h1 style="font-size: 60px; color: #2ecc71; margin: 5px 0;">#<?= $data['no_antrean'] ?></h1>
            </div>

            <table style="width: 100%; font-size: 14px; line-height: 2.2;">
                <tr><td style="color: #666;">ID Booking</td><td>: <b><?= $data['id_booking'] ?></b></td></tr>
                <tr><td style="color: #666;">Tanggal Booking</td><td>: <?= date('d M Y', strtotime($data['tgl_booking'])) ?></td></tr>
                <tr><td style="color: #666;">Nama Pelanggan</td><td>: <b><?= $data['nama'] ?></b></td></tr>
                <tr><td style="color: #666;">No. WhatsApp</td><td>: <?= $data['no_wa'] ?></td></tr>
                <tr><td style="color: #666;">Unit Motor</td><td>: <?= $data['nama_motor'] ?></td></tr>
                <tr><td style="color: #666;">Layanan Servis</td><td>: <span style="color: #e67e22; font-weight: bold;"><?= $data['nama_jasa'] ?></span></td></tr>
                <tr>
                    <td style="color: #666;">Total Pembayaran</td>
                    <td>: <b style="font-size: 18px; color: #27ae60;">Rp <?= number_format($total_tampil, 0, ',', '.') ?></b></td>
                </tr>
                <tr>
                    <td style="color: #666;">Status Saat Ini</td>
                    <td>: <span class="badge-status"><?= strtoupper($data['status']) ?></span></td>
                </tr>
            </table>

            <?php if($data['bukti_bayar']) : ?>
                <div style="margin-top: 20px; padding: 10px; background: #f9f9f9; border-radius: 8px; border: 1px dashed #ccc;">
                    <p style="margin-bottom: 10px; font-weight: bold; font-size: 13px;">Bukti Pembayaran Pelanggan:</p>
                    <a href="../assets/img/<?= $data['bukti_bayar'] ?>" target="_blank">
                        <img src="../assets/img/<?= $data['bukti_bayar'] ?>" style="width: 100%; border-radius: 5px; border: 1px solid #ddd; display: block;">
                    </a>
                    <p style="font-size: 11px; color: #888; text-align: center; margin-top: 5px;">*Klik gambar untuk memperbesar</p>
                </div>
            <?php endif; ?>

            <div style="margin-top: 25px; display: flex; gap: 10px;">
                <a href="manajemen-booking.php" class="btn" style="background: #333; color: white; flex: 1; text-align: center; text-decoration: none; padding: 12px; border-radius: 5px; font-weight: bold;">Kembali</a>
                
                <a href="https://wa.me/<?= preg_replace('/^0/', '62', $data['no_wa']); ?>" target="_blank" class="btn" style="background: #25d366; color: white; flex: 1; text-align: center; text-decoration: none; padding: 12px; border-radius: 5px; font-weight: bold;">Hubungi WA</a>
            </div>
        </div>
    </div>
</body>
</html>