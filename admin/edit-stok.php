<?php
session_start();
include '../config/koneksi.php';

// Proteksi halaman Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

// 1. Ambil Data Barang berdasarkan ID untuk ditampilkan di form
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM stok_barang WHERE id_barang = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) { 
    echo "<script>alert('Data tidak ditemukan!'); window.location='stok-barang.php';</script>"; 
    exit; 
}

// 2. Logika Update (Jika tombol Update diklik)
if (isset($_POST['update'])) {
    $id_barang = $_POST['id_barang'];
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kat       = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok      = mysqli_real_escape_string($conn, $_POST['stok']);
    $harga     = mysqli_real_escape_string($conn, $_POST['harga']);

    $sql = "UPDATE stok_barang SET 
            nama_barang='$nama', 
            kategori='$kat', 
            stok='$stok', 
            harga='$harga' 
            WHERE id_barang='$id_barang'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Berhasil Update!'); window.location='stok-barang.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// PANGGIL TEMPLATE
include 'header.php';
include 'navbar.php';
?>

<div class="container" style="max-width: 600px; margin-top: 30px;">
    <div style="margin-bottom: 20px;">
        <a href="stok-barang.php" style="text-decoration: none; color: #666; font-size: 14px;">&larr; Kembali ke Stok</a>
        <h3 style="margin-top: 10px;">Edit Barang: <?= $data['nama_barang']; ?></h3>
    </div>

    <div class="card" style="border-top: 5px solid #f1c40f;">
        <form action="" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
            <input type="hidden" name="id_barang" value="<?= $data['id_barang']; ?>">
            
            <div class="form-group">
                <label style="display: block; font-weight: bold; margin-bottom: 5px;">Nama Barang:</label>
                <input type="text" name="nama_barang" value="<?= $data['nama_barang']; ?>" required style="width: 100%;">
            </div>
            
            <div class="form-group">
                <label style="display: block; font-weight: bold; margin-bottom: 5px;">Kategori:</label>
                <select name="kategori" required style="width: 100%;">
                    <option value="Oli" <?= ($data['kategori'] == 'Oli' ? 'selected' : ''); ?>>Oli</option>
                    <option value="Sparepart" <?= ($data['kategori'] == 'Sparepart' ? 'selected' : ''); ?>>Sparepart</option>
                    <option value="Aksesoris" <?= ($data['kategori'] == 'Aksesoris' ? 'selected' : ''); ?>>Aksesoris</option>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Stok:</label>
                    <input type="number" name="stok" value="<?= $data['stok']; ?>" required style="width: 100%;">
                </div>
                <div class="form-group">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Harga:</label>
                    <input type="number" name="harga" value="<?= $data['harga']; ?>" required style="width: 100%;">
                </div>
            </div>

            <button type="submit" name="update" class="btn btn-primary" style="margin-top: 10px; padding: 12px; font-weight: bold;">Update Data</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>