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
<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen">

<div class="max-w-2xl mx-auto px-4 py-6 sm:py-12">
    
    <div class="mb-6">
        <a href="stok-barang.php" class="text-slate-400 hover:text-[#f1c40f] text-sm font-semibold transition duration-200 no-underline inline-flex items-center gap-1">
            &larr; Kembali ke Stok
        </a>
        <h3 class="text-xl sm:text-2xl font-bold text-[#f1c40f] mt-3">Edit Barang: <?= $data['nama_barang']; ?></h3>
        <p class="text-slate-400 text-xs sm:text-sm mt-1">Sesuaikan nama item, ganti kategori produk, perbarui jumlah stok masuk, atau ubah harga satuan.</p>
    </div>

    <div class="bg-[#1e293b] p-6 rounded-xl shadow-xl border-t-4 border-[#f1c40f]">
        <form action="" method="POST" class="space-y-5">
            <input type="hidden" name="id_barang" value="<?= $data['id_barang']; ?>">
            
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1.5">Nama Barang :</label>
                <input type="text" name="nama_barang" value="<?= $data['nama_barang']; ?>" required 
                       class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] focus:ring-1 focus:ring-[#f1c40f] outline-none p-3 rounded-lg text-sm transition duration-200"
                       placeholder="Contoh: Oli Shell Advance 1L">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1.5">Kategori :</label>
                <select name="kategori" required 
                        class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] focus:ring-1 focus:ring-[#f1c40f] outline-none p-3 rounded-lg text-sm transition duration-200">
                    <option value="Oli" <?= ($data['kategori'] == 'Oli' ? 'selected' : ''); ?>>Oli</option>
                    <option value="Sparepart" <?= ($data['kategori'] == 'Sparepart' ? 'selected' : ''); ?>>Sparepart</option>
                    <option value="Aksesoris" <?= ($data['kategori'] == 'Aksesoris' ? 'selected' : ''); ?>>Aksesoris</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-1.5">Jumlah Stok :</label>
                    <input type="number" name="stok" value="<?= $data['stok']; ?>" required 
                           class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] focus:ring-1 focus:ring-[#f1c40f] outline-none p-3 rounded-lg text-sm font-bold transition duration-200"
                           placeholder="0">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-1.5">Harga Satuan (Rp) :</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500 text-sm font-bold">Rp</span>
                        <input type="number" name="harga" value="<?= $data['harga']; ?>" required 
                               class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] focus:ring-1 focus:ring-[#f1c40f] outline-none py-3 pl-10 pr-3 rounded-lg text-sm font-bold text-[#e67e22] transition duration-200"
                               placeholder="Harga Jual">
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" name="update" 
                        class="w-full bg-[#3498db] hover:bg-[#2980b9] text-white font-extrabold rounded-lg text-sm p-3.5 transition duration-200 shadow-md tracking-wider uppercase">
                    Update Data Barang
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
<?php include 'footer.php'; ?>