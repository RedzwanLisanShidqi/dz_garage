<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != "pelanggan") { 
    header("location:../login.php"); 
    exit;
}

$id_user = $_SESSION['id_user'];

$sql = "SELECT booking.*, jasa_servis.nama_jasa, jasa_servis.harga as harga_asli 
        FROM booking 
        JOIN jasa_servis ON booking.id_jasa = jasa_servis.id_jasa 
        WHERE booking.id_user = '$id_user' 
        ORDER BY tgl_booking DESC, no_antrean DESC";

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Booking - DZ GARAGE</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .badge { padding: 5px 10px; border-radius: 4px; color: white; font-size: 11px; font-weight: bold; display: inline-block; }
        .bg-pending { background: #f39c12; }
        .bg-terverifikasi { background: #3498db; }
        .bg-menunggu { background: #9b59b6; }
        .bg-lunas { background: #2ecc71; }
        .antrean-tag { background: #f1c40f; color: #fff; padding: 2px 8px; border-radius: 20px; font-weight: bold; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th { background: #1a1a1a; color: #f1c40f; text-align: left; padding: 15px; text-transform: uppercase; font-size: 13px; }
        td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .btn-sm { padding: 6px 12px; font-size: 11px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block; border:none; cursor:pointer; }
        .biaya-info { font-size: 12px; line-height: 1.4; }
        .text-dp { color: #2ecc71; font-weight: bold; }
        .text-sisa { color: #e74c3c; font-weight: bold; }
        .text-lunas { color: #3498db; font-weight: bold; }
    </style>
</head>
<body>
    <nav>
        <h2>DZ <span style="color: var(--primary);">GARAGE</span></h2>
        <div>
            <span>Halo, <strong><?= $_SESSION['nama']; ?></strong></span>
            <a href="index.php" class="btn" style="margin-left:10px; background: #e67e22; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px;">Kembali</a>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h3 style="margin-bottom: 10px;">Riwayat Booking Anda</h3>
            <p style="font-size: 14px; color: #666;">Silahkan lakukan pembayaran sesuai rincian di bawah ini.</p>
            
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 80px;">Antrean</th>
                            <th>Tanggal</th>
                            <th>Motor & Layanan</th>
                            <th>Rincian Biaya</th>
                            <th>Status</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($query) > 0) : ?>
                            <?php while($row = mysqli_fetch_assoc($query)) : 
                                $bayar_sekarang = $row['total_bayar'];
                                $harga_asli = $row['harga_asli'];
                                // Cek apakah ini jasa booking (Lunas) atau servis (DP)
                                $isLunas = ($bayar_sekarang == $harga_asli);
                            ?>
                            <tr>
                                <td><span class="antrean-tag">#<?= $row['no_antrean']; ?></span></td>
                                <td><strong><?= date('d/m/Y', strtotime($row['tgl_booking'])); ?></strong></td>
                                <td>
                                    <strong><?= $row['nama_motor']; ?></strong><br>
                                    <small style="color: #888;"><?= $row['nama_jasa']; ?></small>
                                </td>
                                <td>
                                    <div class="biaya-info">
                                        <?php if($isLunas) : ?>
                                            Tagihan Lunas: <span class="text-lunas">Rp <?= number_format($bayar_sekarang, 0, ',', '.'); ?></span><br>
                                            <small style="color: blue;">*Tanpa Sisa Bayar</small>
                                        <?php else : ?>
                                            DP (25%): <span class="text-dp">Rp <?= number_format($bayar_sekarang, 0, ',', '.'); ?></span><br>
                                            Sisa: <span class="text-sisa">Rp <?= number_format($harga_asli - $bayar_sekarang, 0, ',', '.'); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                        if($row['status'] == 'pending') echo '<span class="badge bg-pending">Menunggu Konfirmasi Admin</span>';
                                        elseif($row['status'] == 'terverifikasi') echo '<span class="badge bg-terverifikasi">Siap Dibayar</span>';
                                        elseif($row['status'] == 'menunggu_verifikasi') echo '<span class="badge bg-menunggu">Cek Bukti Transfer</span>';
                                        elseif($row['status'] == 'lunas') echo '<span class="badge bg-lunas">Dikonfirmasi / Selesai</span>';
                                    ?>
                                </td>
                                <td align="center">
                                    <div style="display: flex; gap: 5px; justify-content: center;">
                                        <?php if($row['status'] == 'lunas') : ?>
                                            <a href="detail-booking.php?id=<?= $row['id_booking']; ?>" class="btn-sm" style="background: #34495e; color: white;">Detail</a>
                                        <?php elseif($row['status'] == 'terverifikasi') : ?>
                                            <a href="pembayaran.php?id=<?= $row['id_booking']; ?>" class="btn-sm" style="background: #2ecc71; color: white;">
                                                💳 <?= $isLunas ? 'Bayar Lunas' : 'Bayar DP'; ?>
                                            </a>
                                        <?php else : ?>
                                            <span style="color: #ccc;">-</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: #999;">Belum ada riwayat booking.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>