<?php
session_start();
include '../config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

// 1. Hitung Total Keuntungan Keseluruhan
$total_semua = mysqli_query($conn, "SELECT SUM(total_bayar) as total FROM booking WHERE status = 'lunas'");
$data_total = mysqli_fetch_assoc($total_semua);

// 2. Ambil data keuntungan per bulan
$laporan_bulanan = mysqli_query($conn, "SELECT 
    DATE_FORMAT(tgl_booking, '%M %Y') as bulan_label, 
    DATE_FORMAT(tgl_booking, '%Y-%m') as bulan_val,
    SUM(total_bayar) as untung_bersih,
    COUNT(id_booking) as total_unit
    FROM booking 
    WHERE status = 'lunas' 
    GROUP BY bulan_label 
    ORDER BY tgl_booking DESC");

include 'header.php';
include 'navbar.php';
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div>
            <h3>Laporan Keuangan & Penjualan</h3>
            <p style="color: #666; font-size: 14px;">Pantau performa bisnis DZ Garage kamu secara berkala.</p>
        </div>
        <a href="index.php" class="btn" style="background: #34495e; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 13px;">&larr; Kembali</a>
    </div>

    <div style="display: flex; gap: 20px; margin-bottom: 30px;">
        <div class="card" style="flex: 1; background: #1a1a1a; color: white; border-bottom: 5px solid #f1c40f;">
            <p style="margin: 0; font-size: 14px; color: #aaa;">Total Keuntungan (Lunas)</p>
            <h2 style="color: #f1c40f; margin: 10px 0 0 0;">Rp <?= number_format($data_total['total'] ?? 0, 0, ',', '.'); ?></h2>
        </div>
        <div class="card" style="flex: 1; border-left: 5px solid #2ecc71;">
            <p style="margin: 0; font-size: 14px; color: #666;">Status Bisnis</p>
            <h2 style="color: #2ecc71; margin: 10px 0 0 0;">Sangat Baik</h2>
        </div>
    </div>

    <div class="card" style="padding: 0; overflow: hidden; border-radius: 10px;">
        <div style="padding: 20px; border-bottom: 1px solid #eee; background: #fcfcfc;">
            <h4 style="margin: 0;">Detail Laporan Bulanan</h4>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th style="text-align: center;">Jumlah Unit</th>
                        <th>Total Pendapatan</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($laporan_bulanan)) : ?>
                    <tr>
                        <td><strong><?= $row['bulan_label']; ?></strong></td>
                        <td align="center"><?= $row['total_unit']; ?> Unit</td>
                        <td style="color: #27ae60; font-weight: bold;">
                            Rp <?= number_format($row['untung_bersih'], 0, ',', '.'); ?>
                        </td>
                        <td align="center">
                            <a href="export-excel.php?bulan=<?= $row['bulan_val']; ?>&nama=<?= $row['bulan_label']; ?>" 
                               class="btn" 
                               style="background: #27ae60; color: white; padding: 6px 12px; font-size: 11px; text-decoration: none; border-radius: 4px; font-weight: bold;">
                               📩 Download Excel
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>