<?php
session_start();
include '../config/koneksi.php';

// Proteksi halaman
if ($_SESSION['role'] != "pelanggan") { 
    header("location:../login.php"); 
    exit;
}

$id_jasa = $_GET['id'];
// Ambil data layanan berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM jasa_servis WHERE id_jasa = '$id_jasa'");
$data = mysqli_fetch_assoc($query);

// Tentukan apakah ini "Jasa Booking Saja"
// Sesuaikan teks 'Jasa Booking Saja' dengan nama yang ada di database kamu
$isJasaBooking = (strpos(strtolower($data['nama_jasa']), 'booking') !== false);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - DZ GARAGE</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav>
        <h2>DZ <span style="color: var(--primary);">GARAGE</span></h2>
        
        <div>
            <span>Halo, <strong><?= $_SESSION['nama']; ?></strong></span>
            <a href="index.php" class="btn btn-primary" style="margin-left:10px; background: #e67e22;">
                Kembali
            </a>
        </div>
    </nav>

    <div class="container" style="max-width: 600px; margin-top: 30px;">
        <div class="card">
            <h3 style="margin-bottom: 0;">Form Booking Servis</h3>
            <p style="font-size: 14px; color: #666; margin-bottom: 20px;">Isi detail kendaraan Anda untuk memesan antrean.</p>
            <hr>
            
            <form action="proses-booking.php" method="POST" style="margin-top: 20px;">
                <input type="hidden" name="id_jasa" value="<?= $id_jasa; ?>">
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Layanan:</label>
                    <input type="text" value="<?= $data['nama_jasa']; ?>" disabled 
                           style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9; cursor: not-allowed;">
                </div>

                <div style="margin-bottom: 20px; padding: 15px; background: #fffde7; border-left: 5px solid #f1c40f; border-radius: 8px;">
                    <p style="margin: 0; font-size: 14px; color: #333;">
                        <strong>Estimasi Pembayaran:</strong><br>
                        Harga Layanan: Rp <?= number_format($data['harga'], 0, ',', '.'); ?><br>
                        <?php if ($isJasaBooking): ?>
                            <span style="color: #d35400; font-weight: bold;">Jenis: Jasa Booking Saja (Wajib Bayar Lunas)</span><br>
                            <span style="font-size: 18px; color: var(--primary);">Total Bayar: Rp <?= number_format($data['harga'], 0, ',', '.'); ?></span>
                        <?php else: ?>
                            <span style="color: #27ae60; font-weight: bold;">Jenis: Servis Rutin (DP 25% Terlebih Dahulu)</span><br>
                            <span style="font-size: 18px; color: var(--primary);">Total DP: Rp <?= number_format($data['harga'] * 0.25, 0, ',', '.'); ?></span>
                        <?php endif; ?>
                    </p>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Tipe / Nama Motor:</label>
                    <input type="text" name="nama_motor" class="form-control" 
                           placeholder="Contoh: Honda Vario 150" required 
                           style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Tanggal Rencana Datang:</label>
                    <input type="date" name="tgl_booking" class="form-control" 
                           min="<?= date('Y-m-d'); ?>" required 
                           style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                </div>

                <button type="submit" name="submit_booking" class="btn btn-primary" 
                        style="width: 100%; padding: 12px; font-size: 16px; font-weight: bold; margin-top: 10px;">
                    Ajukan Booking
                </button>
                
                <a href="index.php" style="display: block; text-align: center; margin-top: 15px; color: #e67e22; text-decoration: none; font-weight: bold;">
                    &larr; Batal dan Kembali
                </a>
            </form>
        </div>
    </div>
</body>
</html>