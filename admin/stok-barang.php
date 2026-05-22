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
<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen">

<div class="max-w-7xl mx-auto px-4 py-6 sm:py-10">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-[#1e293b] p-6 rounded-xl shadow-lg border-l-4 border-[#3498db] gap-4 mb-8">
        <div>
            <h3 class="text-xl sm:text-2xl font-bold text-[#f1c40f]">Manajemen Stok Barang</h3>
            <p class="text-slate-400 text-sm mt-1">Kelola persediaan oli, sparepart, dan aksesoris bengkel.</p>
        </div>
        <a href="index.php" class="bg-[#334155] hover:bg-[#475569] text-white px-4 py-2 rounded-lg text-sm font-bold transition duration-200 no-underline self-end sm:self-center">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-[#1e293b] p-6 rounded-xl shadow-xl border-l-4 border-[#3498db] mb-8">
        <h4 class="text-base sm:text-lg font-bold text-[#f1c40f] mb-4">Tambah Stok Barang Baru</h4>
        <form action="" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input type="text" name="nama_barang" placeholder="Nama Barang" required class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] outline-none p-2.5 rounded-lg text-sm">
            
            <select name="kategori" required class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] outline-none p-2.5 rounded-lg text-sm">
                <option value="">-- Pilih Kategori --</option>
                <option value="Oli">Oli</option>
                <option value="Sparepart">Sparepart</option>
                <option value="Aksesoris">Aksesoris</option>
            </select>
            
            <input type="number" name="stok" placeholder="Jumlah Stok" required class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] outline-none p-2.5 rounded-lg text-sm">
            
            <input type="number" name="harga" placeholder="Harga Satuan" required class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] outline-none p-2.5 rounded-lg text-sm">
            
            <button type="submit" name="tambah" class="w-full bg-[#3498db] hover:bg-[#2980b9] text-white font-bold rounded-lg text-sm p-2.5 transition duration-200 shadow-md">
                + Tambah
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#1a1a1a] border-b border-slate-700 text-[#f1c40f] text-sm font-bold">
                        <th class="p-4 text-center w-16">ID</th>
                        <th class="p-4">NAMA BARANG</th>
                        <th class="p-4">KATEGORI</th>
                        <th class="p-4 text-center w-24">STOK</th>
                        <th class="p-4 w-44">HARGA</th>
                        <th class="p-4 text-center w-44">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm text-slate-800">
                    <?php if (mysqli_num_rows($query) > 0) : ?>
                        <?php while($row = mysqli_fetch_assoc($query)) : ?>
                        <tr class="hover:bg-slate-50 transition duration-150">
                            <td class="p-4 text-center font-bold text-slate-500"><?= $row['id_barang']; ?></td>
                            
                            <td class="p-4 font-extrabold text-[#1e293b] text-base tracking-wide"><?= $row['nama_barang']; ?></td>
                            
                            <td class="p-4">
                                <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md text-xs font-bold border border-slate-200">
                                    <?= $row['kategori'] ?? '-'; ?>
                                </span>
                            </td>
                            <td class="p-4 text-center font-bold text-slate-700"><?= $row['stok']; ?></td>
                            <td class="p-4 font-extrabold text-[#e67e22] text-base">
                                Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                            </td>
                            <td class="p-4">
                                <div class="flex gap-2 justify-center">
                                    <a href="edit-stok.php?id=<?= $row['id_barang']; ?>" class="bg-[#3498db] hover:bg-[#2980b9] text-white px-3 py-1.5 rounded-md text-xs font-bold transition duration-200 no-underline shadow-sm">
                                        Edit
                                    </a>
                                    <a href="hapus-stok.php?id=<?= $row['id_barang']; ?>" class="bg-[#e74c3c] hover:bg-[#c0392b] text-white px-3 py-1.5 rounded-md text-xs font-bold transition duration-200 no-underline shadow-sm" onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center p-12 text-slate-400 font-medium bg-slate-50">
                                📦 Belum ada data stok barang yang terdaftar.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
<?php include 'footer.php'; ?>