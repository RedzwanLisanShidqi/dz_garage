<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) { header("location:../login.php"); exit; }

// Pastikan ada ID yang dikirim
if (!isset($_GET['id'])) { header("location:status-booking.php"); exit; }

$id = mysqli_real_escape_string($conn, $_GET['id']);

// QUERY: Mengambil data booking dan join ke jasa untuk rincian harga
$sql = "SELECT booking.*, jasa_servis.nama_jasa, jasa_servis.harga as harga_asli 
        FROM booking 
        JOIN jasa_servis ON booking.id_jasa = jasa_servis.id_jasa 
        WHERE id_booking = '$id'";

$query = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan atau status belum di-ACC admin (masih pending)
if (!$data || $data['status'] == 'pending') {
    echo "<script>alert('Booking Anda belum disetujui admin atau tidak ditemukan.'); window.location='status-booking.php';</script>";
    exit;
}

// LOGIKA DP 25% (Hanya untuk tampilan instruksi transfer)
$total_final = $data['total_bayar']; 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran - DZ GARAGE</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 500px; margin-top: 30px;">
        <div class="card" style="border-top: 5px solid #2ecc71;">
            <h3 style="text-align: center;">Konfirmasi Pembayaran</h3>
            <hr style="opacity: 0.1;">

            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <p style="margin: 0; color: #666; font-size: 13px;">Total DP (25%) yang harus dibayar:</p>
                <h2 style="margin: 5px 0; color: #2ecc71;">Rp <?= number_format($total_final, 0, ',', '.') ?></h2>
                <small style="color: #888;">Metode: <b>Transfer Bank (BCA 1660805024 a/n Dwi Kuncoro)</b></small>
            </div>

            <form action="proses-pembayaran.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_booking" value="<?= $data['id_booking'] ?>">
                
                <input type="hidden" name="total_bayar" value="<?= $total_final ?>">

                <label style="display: block; margin-bottom: 8px; font-weight: bold;">Upload Bukti Transfer:</label>
                <input type="file" name="bukti_bayar" required style="width: 100%; margin-bottom: 20px;">

                <button type="submit" name="upload" class="btn" style="background: #2ecc71; color: white; width: 100%; padding: 12px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer;">
                    Kirim Bukti Pembayaran
                </button>
                <a href="status-booking.php" style="display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; font-size: 14px;">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>