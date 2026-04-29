<?php
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];
    
    // Logika Upload Gambar
    $nama_file = $_FILES['gambar']['name'];
    $ukuran_file = $_FILES['gambar']['size'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    
    // Acak nama file agar tidak bentrok
    $ekstensi_valid = ['jpg', 'jpeg', 'png'];
    $ekstensi = explode('.', $nama_file);
    $ekstensi = strtolower(end($ekstensi));

    if (!in_array($ekstensi, $ekstensi_valid)) {
        echo "<script>alert('Yang anda upload bukan gambar!'); window.location='stok-barang.php';</script>";
        exit;
    }

    $nama_file_baru = uniqid() . '.' . $ekstensi;
    move_uploaded_file($tmp_name, '../assets/img/' . $nama_file_baru);

    // Simpan ke Database
    $query = "INSERT INTO barang (nama_barang, harga, stok, gambar) VALUES ('$nama', '$harga', '$stok', '$nama_file_baru')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Barang Berhasil Ditambah!'); window.location='stok-barang.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>