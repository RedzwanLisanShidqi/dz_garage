<?php
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama     = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $harga    = $_POST['harga'];
    $stok     = $_POST['stok'];
    
    // Simpan ke Database (Kolom gambar sudah dihapus)
    $query = "INSERT INTO stok_barang (nama_barang, kategori, harga, stok) VALUES ('$nama', '$kategori', '$harga', '$stok')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Barang Berhasil Ditambah!'); window.location='stok-barang.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>