<?php
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    // DISINI KITA TAMBAHKAN FUNGSINYA BIAR COCOK SAMA LAPORAN, BRADER!
    $nama  = mysqli_real_escape_string($conn, $_POST['nama_jasa']);
    $ket   = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);

    $query = "INSERT INTO jasa_servis (nama_jasa, keterangan_paket, harga) VALUES ('$nama', '$ket', '$harga')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Jasa Berhasil Ditambah!'); window.location='jasa-servis.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>