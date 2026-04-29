<?php
session_start();
include '../config/koneksi.php';

// Proteksi halaman Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

// Proses Tambah Barang
if (isset($_POST['tambah'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kat    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok   = mysqli_real_escape_string($conn, $_POST['stok']);
    $harga  = mysqli_real_escape_string($conn, $_POST['harga']);

    $sql = "INSERT INTO stok_barang (nama_barang, kategori, stok, harga) VALUES ('$nama', '$kat', '$stok', '$harga')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Barang berhasil ditambahkan!'); window.location='stok-barang.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Ambil Data Stok
$query = mysqli_query($conn, "SELECT * FROM stok_barang ORDER BY id_barang DESC");

// PANGGIL TEMPLATE
include 'header.php';
include 'navbar.php';
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h3>Manajemen Stok Barang</h3>
            <p style="color: #666; font-size: 14px;">Kelola persediaan oli, sparepart, dan aksesoris bengkel.</p>
        </div>
        <a href="index.php" class="btn" style="background: #34495e; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 13px;">&larr; Kembali</a>
    </div>

    <div class="card" style="margin-bottom: 30px; border-left: 5px solid #3498db;">
        <h4 style="margin-top: 0;">Tambah Stok Barang Baru</h4>
        <form action="" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-top: 15px;">
            <input type="text" name="nama_barang" placeholder="Nama Barang" required>
            <select name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Oli">Oli</option>
                <option value="Sparepart">Sparepart</option>
                <option value="Aksesoris">Aksesoris</option>
            </select>
            <input type="number" name="stok" placeholder="Jumlah Stok" required>
            <input type="number" name="harga" placeholder="Harga Satuan" required>
            <button type="submit" name="tambah" class="btn btn-primary" style="font-weight: bold;">+ Tambah</button>
        </form>
    </div>

    <div class="card" style="padding: 0; overflow: hidden; border-radius: 10px;">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">ID</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th style="width: 80px; text-align: center;">Stok</th>
                        <th style="width: 150px;">Harga</th>
                        <th style="width: 150px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0) : ?>
                        <?php while($row = mysqli_fetch_assoc($query)) : ?>
                        <tr>
                            <td align="center"><b><?= $row['id_barang']; ?></b></td>
                            <td><strong style="color: #1a1a1a;"><?= $row['nama_barang']; ?></strong></td>
                            <td><span style="background: #f4f4f4; padding: 3px 8px; border-radius: 4px; font-size: 12px;"><?= $row['kategori'] ?? '-'; ?></span></td>
                            <td align="center"><b><?= $row['stok']; ?></b></td>
                            <td style="font-weight: bold; color: #e67e22;">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td align="center">
                                <div style="display: flex; gap: 5px; justify-content: center;">
                                    <a href="edit-stok.php?id=<?= $row['id_barang']; ?>" class="btn" style="background: #3498db; color: white; padding: 6px 12px; font-size: 11px; text-decoration: none; border-radius: 4px; font-weight: bold;">Edit</a>
                                    <a href="hapus-stok.php?id=<?= $row['id_barang']; ?>" class="btn" style="background: #e74c3c; color: white; padding: 6px 12px; font-size: 11px; text-decoration: none; border-radius: 4px; font-weight: bold;" onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #999;">Belum ada data stok barang.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>