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

// PANGGIL TEMPLATE
include 'header.php';
include 'navbar.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen">

<div class="max-w-3xl mx-auto px-4 py-6 sm:py-10">
    
    <div class="bg-[#1e293b] p-6 sm:p-8 rounded-xl shadow-xl border-t-4 border-[#3498db]">
        <div class="mb-6">
            <h4 class="text-xl font-bold text-[#f1c40f]">Tambah Stok Barang Baru</h4>
            <p class="text-slate-400 text-xs mt-1">Masukkan data inventory baru untuk stok sparepart atau oli bengkel.</p>
        </div>

        <form action="" method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1">Nama Barang :</label>
                <input type="text" name="nama_barang" placeholder="Contoh: Oli Motul Expert 10W-40" required 
                       class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] outline-none p-3 rounded-lg text-sm transition">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1">Kategori Barang :</label>
                <select name="kategori" required 
                        class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] outline-none p-3 rounded-lg text-sm transition">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Oli">Oli</option>
                    <option value="Sparepart">Sparepart</option>
                    <option value="Aksesoris">Aksesoris</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1">Jumlah Stok Awal :</label>
                <input type="number" name="stok" placeholder="Contoh: 20" required 
                       class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] outline-none p-3 rounded-lg text-sm transition">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1">Harga Satuan (Rp) :</label>
                <input type="number" name="harga" placeholder="Contoh: 85000" required 
                       class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] outline-none p-3 rounded-lg text-sm transition">
            </div>
            
            <div class="flex items-center gap-3 pt-3 border-t border-slate-700">
                <button type="submit" name="tambah" class="bg-[#3498db] hover:bg-[#2980b9] text-white px-5 py-2.5 rounded-lg text-sm font-bold transition duration-200 shadow-md">
                    Simpan Barang
                </button>
                <a href="stok-barang.php" class="bg-[#334155] hover:bg-[#475569] text-white px-5 py-2.5 rounded-lg text-sm font-bold transition duration-200 no-underline text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
<?php include 'footer.php'; ?>