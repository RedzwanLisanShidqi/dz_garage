<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) { header("location:../login.php"); exit; }

$id = $_GET['id'];
$id_user_login = $_SESSION['id_user'];
$role = $_SESSION['role'];

// Query JOIN untuk ambil semua data termasuk harga asli dari jasa_servis
$sql = "SELECT booking.*, jasa_servis.nama_jasa, jasa_servis.harga as harga_paket, users.nama, users.no_wa 
        FROM booking 
        JOIN jasa_servis ON booking.id_jasa = jasa_servis.id_jasa 
        JOIN users ON booking.id_user = users.id_user 
        WHERE id_booking = '$id'";

$query = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($query);

// CEK 1: Data ada atau tidak?
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='status-booking.php';</script>";
    exit;
}

// CEK 2: Proteksi (Pelanggan dilarang intip booking orang lain)
if ($role == 'pelanggan' && $data['id_user'] != $id_user_login) {
    echo "<script>alert('Akses dilarang!'); window.location='status-booking.php';</script>";
    exit;
}

// LOGIKA FIX TOTAL RP 0
// Jika total_bayar di database kosong/0, gunakan harga dari tabel jasa_servis
$total_tampil = ($data['total_bayar'] > 0) ? $data['total_bayar'] : $data['harga_paket'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Booking - DZ GARAGE</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .badge-status {
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            color: #fff;
            background: #f1c40f; /* default warna kuning */
        }
    </style>
</head>
<body>
    <div class="container" style="max-width: 500px; margin-top: 50px;">
        <div class="card" style="border-top: 5px solid #f1c40f; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h3 style="text-align: center; margin-bottom: 5px;">Rincian Pemesanan</h3>
            <p style="text-align: center; color: #888; font-size: 13px; margin-top: 0;">DZ GARAGE - Spesialis Motor</p>
            <hr style="opacity: 0.1; margin: 15px 0;">
            
            <div style="text-align: center; margin-bottom: 20px;">
                <small style="color: #888; text-transform: uppercase; letter-spacing: 1px;">Nomor Antrean</small>
                <h1 style="font-size: 60px; color: #1a1a1a; margin: 5px 0;">#<?= $data['no_antrean'] ?></h1>
            </div>

            <table style="width: 100%; font-size: 14px; line-height: 2.2;">
                <tr><td style="color: #666;">ID Booking</td><td>: <b><?= $data['id_booking'] ?></b></td></tr>
                <tr><td style="color: #666;">Tanggal</td><td>: <?= date('d M Y', strtotime($data['tgl_booking'])) ?></td></tr>
                <tr><td style="color: #666;">Nama Pelanggan</td><td>: <?= $data['nama'] ?></td></tr>
                <tr><td style="color: #666;">Unit Motor</td><td>: <?= $data['nama_motor'] ?></td></tr>
                <tr><td style="color: #666;">Paket Layanan</td><td>: <span style="color: #e67e22; font-weight: bold;"><?= $data['nama_jasa'] ?></span></td></tr>
                <tr>
                    <td style="color: #666;">Total Bayar</td>
                    <td>: <b style="font-size: 18px; color: #27ae60;">Rp <?= number_format($total_tampil, 0, ',', '.') ?></b></td>
                </tr>
                <tr>
                    <td style="color: #666;">Status</td>
                    <td>: <span class="badge-status"><?= strtoupper($data['status']) ?></span></td>
                </tr>
            </table>

            <?php if($data['bukti_bayar']) : ?>
                <div style="margin-top: 20px; padding: 10px; background: #f9f9f9; border-radius: 8px;">
                    <p style="margin-bottom: 10px; font-weight: bold; font-size: 13px;">Bukti Pembayaran:</p>
                    <img src="../assets/img/<?= $data['bukti_bayar'] ?>" style="width: 100%; border-radius: 5px; border: 1px solid #ddd; display: block;">
                </div>
            <?php endif; ?>

            <div style="margin-top: 25px; display: flex; gap: 10px;">
                <a href="status-booking.php" class="btn" style="background: #333; color: white; flex: 1; text-align: center; text-decoration: none; padding: 12px; border-radius: 5px; font-weight: bold;">Kembali</a>
                
                <?php if($data['status'] == 'terverifikasi') : ?>
                <a href="pembayaran.php?id=<?= $data['id_booking'] ?>" class="btn" style="background: #27ae60; color: white; flex: 1; text-align: center; text-decoration: none; padding: 12px; border-radius: 5px; font-weight: bold;">Bayar Sekarang</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>