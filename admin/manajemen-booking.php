<?php
session_start();
include '../config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

// QUERY
$sql = "SELECT booking.*, jasa_servis.nama_jasa, users.nama, users.no_wa 
        FROM booking 
        JOIN jasa_servis ON booking.id_jasa = jasa_servis.id_jasa 
        JOIN users ON booking.id_user = users.id_user 
        ORDER BY tgl_booking DESC, no_antrean DESC"; 

$query = mysqli_query($conn, $sql);

include 'header.php';
include 'navbar.php';
?>

<style>
    /* Style untuk tombol aksi yang tersisa */
    .btn-acc { background: #3498db; color: white; padding: 6px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; border: none; font-size: 13px; transition: 0.3s; }
    .btn-lunas { background: #2ecc71; color: white; padding: 6px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; border: none; font-size: 13px; transition: 0.3s; }
    .btn-hapus { background: #e74c3c; color: white; padding: 6px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; border: none; font-size: 13px; transition: 0.3s; }
    .btn-acc:hover, .btn-lunas:hover, .btn-hapus:hover { opacity: 0.8; }
    .btn-detail { background: #f1c40f; color: white; padding: 6px 10px; border-radius: 6px; text-decoration: none; font-size: 13px; }
    .btn-bukti { background: #9b59b6; color: white; padding: 6px 10px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; }
    
    table thead th { background: #1a1a1a; color: #f1c40f; padding: 15px; text-transform: uppercase; font-size: 12px; }
    .id-tag { color: #888; font-family: monospace; font-size: 11px; }
</style>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h3>Daftar Antrean & Pembayaran</h3>
            <p style="color: #666; font-size: 14px;">Kelola antrean masuk dan konfirmasi pembayaran.</p>
        </div>
        <a href="index.php" class="btn" style="background: #34495e; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 13px;">&larr; Kembali</a>
    </div>

    <div class="card" style="padding: 0; overflow: hidden; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th style="text-align: center;">No</th>
                        <th>ID Booking</th> 
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Motor & Layanan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query)) : ?>
                    <tr>
                        <td align="center"><div class="antrean-circle"><?= $row['no_antrean']; ?></div></td>
                        <td><span class="id-tag"><?= $row['id_booking']; ?></span></td> 
                        <td><b><?= date('d/m/Y', strtotime($row['tgl_booking'])); ?></b></td>
                        <td><b><?= $row['nama']; ?></b><br><small><?= $row['no_wa']; ?></small></td>
                        <td><b><?= $row['nama_motor']; ?></b><br><small><?= $row['nama_jasa']; ?></small></td>
                        <td style="font-weight: bold; color: #e67e22;">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                        <td>
                            <?php 
                                if($row['status'] == 'pending') echo '<span class="badge bg-pending">Pending</span>';
                                elseif($row['status'] == 'terverifikasi') echo '<span class="badge bg-terverifikasi">Wait Transfer</span>';
                                elseif($row['status'] == 'menunggu_verifikasi') echo '<span class="badge bg-menunggu">Cek Bukti</span>';
                                elseif($row['status'] == 'lunas') echo '<span class="badge bg-lunas">Lunas</span>';
                            ?>
                        </td>
                        <td align="center">
                            <div style="display: flex; gap: 8px; justify-content: center; align-items: center;">
                                <a href="detail-booking.php?id=<?= $row['id_booking']; ?>" class="btn-detail" title="Detail">ℹ️</a>
                                
                                <?php if($row['status'] == 'pending') : ?>
                                    <a href="acc-booking.php?id=<?= $row['id_booking']; ?>" class="btn-acc">ACC</a>
                                
                                <?php elseif($row['status'] == 'menunggu_verifikasi') : ?>
                                    <a href="../assets/img/<?= $row['bukti_bayar']; ?>" target="_blank" class="btn-bukti" title="Lihat Bukti Transfer">🖼️</a>
                                    <a href="konfirmasi-lunas.php?id=<?= $row['id_booking']; ?>" class="btn-lunas" onclick="return confirm('Konfirmasi Lunas?')">Lunas</a>
                                <?php endif; ?>

                                <a href="hapus-booking.php?id=<?= $row['id_booking']; ?>" class="btn-hapus" onclick="return confirm('Hapus data ini?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>