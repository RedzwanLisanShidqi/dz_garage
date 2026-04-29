<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php"); exit;
}

// Ambil data lama
$id = $_GET['id'];
$get = mysqli_query($conn, "SELECT * FROM jasa_servis WHERE id_jasa = '$id'");
$data = mysqli_fetch_assoc($get);

// Proses Update
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_jasa']);
    $ket  = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $hrg  = $_POST['harga'];

    $sql = "UPDATE jasa_servis SET nama_jasa='$nama', keterangan_paket='$ket', harga='$hrg' WHERE id_jasa='$id'";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Jasa berhasil diupdate!'); window.location='jasa-servis.php';</script>";
    }
}

include 'header.php';
include 'navbar.php';
?>

<div class="container" style="max-width: 600px;">
    <div style="margin-bottom: 20px;">
        <a href="jasa-servis.php" style="text-decoration: none; color: #666; font-size: 14px;">&larr; Kembali</a>
        <h3 style="margin-top: 10px;">Edit Paket Jasa</h3>
    </div>

    <div class="card" style="border-top: 5px solid #3498db;">
        <form action="" method="POST">
            <label style="font-weight: bold; display: block; margin-bottom: 5px;">Nama Paket:</label>
            <input type="text" name="nama_jasa" value="<?= $data['nama_jasa']; ?>" required style="width:100%; margin-bottom:15px; padding:10px; border:1px solid #ddd; border-radius:5px;">
            
            <label style="font-weight: bold; display: block; margin-bottom: 5px;">Keterangan Paket:</label>
            <textarea name="keterangan" rows="5" required style="width:100%; margin-bottom:15px; padding:10px; border:1px solid #ddd; border-radius:5px; font-family:inherit;"><?= $data['keterangan_paket']; ?></textarea>
            
            <label style="font-weight: bold; display: block; margin-bottom: 5px;">Harga (Rp):</label>
            <input type="number" name="harga" value="<?= $data['harga']; ?>" required style="width:100%; margin-bottom:20px; padding:10px; border:1px solid #ddd; border-radius:5px;">
            
            <button type="submit" name="update" class="btn btn-primary" style="width:100%; padding:12px; font-weight:bold;">Simpan Perubahan</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>