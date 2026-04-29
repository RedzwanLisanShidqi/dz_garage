<?php
session_start();
include '../config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM jasa_servis ORDER BY id_jasa DESC");

include 'header.php';
include 'navbar.php';
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h3>Manajemen Jasa Servis</h3>
            <p style="color: #666; font-size: 14px;">Tambah, edit, atau hapus paket layanan servis bengkel.</p>
        </div>
        <div>
            <a href="index.php" class="btn" style="background: #34495e; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 13px;">&larr; Kembali</a>
            <button onclick="document.getElementById('formJasa').style.display='block'" class="btn btn-primary">+ Tambah Jasa</button>
        </div>
    </div>

    <div id="formJasa" class="card" style="display:none; margin-bottom: 25px; border-left: 5px solid #f1c40f;">
        <h4 style="margin-top: 0;">Tambah Paket Jasa Baru</h4>
        <form action="proses-jasa.php" method="POST">
            <label>Nama Paket:</label>
            <input type="text" name="nama_jasa" placeholder="Contoh: Servis Ringan" required style="width:100%; margin-bottom:10px;">
            
            <label>Keterangan Layanan:</label>
            <textarea name="keterangan" placeholder="Contoh: Ganti Oli, Bersihkan Karburator" rows="3" required style="width:100%; margin-bottom:10px;"></textarea>
            
            <label>Harga (Rp):</label>
            <input type="number" name="harga" placeholder="Harga Jasa" required style="width:100%; margin-bottom:10px;">
            
            <div style="margin-top: 10px;">
                <button type="submit" name="simpan" class="btn btn-primary">Simpan Jasa</button>
                <button type="button" onclick="document.getElementById('formJasa').style.display='none'" class="btn" style="background:#ddd; color: #333;">Batal</button>
            </div>
        </form>
    </div>

    <div class="card" style="padding: 0; overflow: hidden; border-radius: 10px;">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th style="text-align: center; width: 50px;">No</th>
                        <th>Nama Jasa</th>
                        <th>Keterangan Paket</th>
                        <th>Harga</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)) : ?>
                    <tr>
                        <td align="center"><b><?= $no++; ?></b></td>
                        <td><strong style="color: #1a1a1a;"><?= $row['nama_jasa']; ?></strong></td>
                        <td style="font-size: 13px; color: #666; line-height: 1.5;"><?= nl2br($row['keterangan_paket']); ?></td>
                        <td style="font-weight: bold; color: #e67e22;">
                            Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                        </td>
                        <td align="center">
                            <div style="display: flex; gap: 5px; justify-content: center;">
                                <a href="edit-jasa.php?id=<?= $row['id_jasa']; ?>" class="btn" style="background: #3498db; color: white; padding: 6px 12px; font-size: 11px; text-decoration: none; border-radius: 4px; font-weight: bold;">Edit</a>
                                <a href="hapus-jasa.php?id=<?= $row['id_jasa']; ?>" class="btn" style="background:#e74c3c; color:white; padding:6px 12px; font-size:11px; text-decoration:none; border-radius:4px; font-weight:bold;" onclick="return confirm('Yakin ingin menghapus jasa ini?')">Hapus</a>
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