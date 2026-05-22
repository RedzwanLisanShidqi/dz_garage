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
<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen">

<div class="max-w-7xl mx-auto px-4 py-6 sm:py-10">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-[#1e293b] p-6 rounded-xl shadow-lg border-l-4 border-[#3498db] gap-4 mb-8">
        <div>
            <h3 class="text-xl sm:text-2xl font-bold text-[#f1c40f]">Manajemen Jasa Servis</h3>
            <p class="text-slate-400 text-sm mt-1">Tambah, edit, atau hapus paket layanan servis bengkel.</p>
        </div>
        <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
            <a href="index.php" class="bg-[#334155] hover:bg-[#475569] text-white px-4 py-2 rounded-lg text-sm font-bold transition duration-200 no-underline">
                &larr; Kembali
            </a>
            <button onclick="document.getElementById('formJasa').classList.remove('hidden')" class="bg-[#3498db] hover:bg-[#2980b9] text-white px-4 py-2 rounded-lg text-sm font-bold transition duration-200">
                + Tambah Jasa
            </button>
        </div>
    </div>

    <div id="formJasa" class="hidden bg-[#1e293b] p-6 rounded-xl shadow-xl border-l-4 border-[#f1c40f] mb-8">
        <h4 class="text-lg font-bold text-[#f1c40f] mb-4">Tambah Paket Jasa Baru</h4>
        <form action="proses-jasa.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1">Nama Paket :</label>
                <input type="text" name="nama_jasa" placeholder="Contoh: Servis Ringan" required class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] outline-none p-3 rounded-lg text-sm">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1">Keterangan Layanan :</label>
                <textarea name="keterangan" placeholder="Contoh: Ganti Oli, Bersihkan Karburator" rows="3" required class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] outline-none p-3 rounded-lg text-sm"></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1">Harga (Rp) :</label>
                <input type="number" name="harga" placeholder="Harga Jasa" required class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] outline-none p-3 rounded-lg text-sm">
            </div>
            
            <div class="flex items-center gap-2 pt-2">
                <button type="submit" name="simpan" class="bg-[#f1c40f] hover:bg-[#d4af37] text-[#1a1a1a] px-4 py-2 rounded-lg text-sm font-bold transition duration-200">
                    Simpan Jasa
                </button>
                <button type="button" onclick="document.getElementById('formJasa').classList.add('hidden')" class="bg-[#334155] hover:bg-[#475569] text-white px-4 py-2 rounded-lg text-sm font-bold transition duration-200">
                    Batal
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#1a1a1a] border-b border-slate-700 text-[#f1c40f] text-sm font-bold">
                        <th class="p-4 text-center w-16">NO</th>
                        <th class="p-4">NAMAJASA</th>
                        <th class="p-4">KETERANGAN PAKET</th>
                        <th class="p-4">HARGA</th>
                        <th class="p-4 text-center w-44">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm text-slate-800">
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)) : ?>
                    <tr class="hover:bg-slate-50 transition duration-150">
                        <td class="p-4 text-center font-bold text-slate-500"><?= $no++; ?></td>
                        <td class="p-4 font-extrabold text-[#1e293b] text-base tracking-wide"><?= $row['nama_jasa']; ?></td>
                        <td class="p-4 text-slate-600 leading-relaxed max-w-xs sm:max-w-md"><?= nl2br($row['keterangan_paket']); ?></td>
                        <td class="p-4 font-extrabold text-[#e67e22] text-base">
                            Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                        </td>
                        <td class="p-4">
                            <div class="flex gap-2 justify-center">
                                <a href="edit-jasa.php?id=<?= $row['id_jasa']; ?>" class="bg-[#3498db] hover:bg-[#2980b9] text-white px-3 py-1.5 rounded-md text-xs font-bold transition duration-200 no-underline shadow-sm">
                                    Edit
                                </a>
                                <a href="hapus-jasa.php?id=<?= $row['id_jasa']; ?>" class="bg-[#e74c3c] hover:bg-[#c0392b] text-white px-3 py-1.5 rounded-md text-xs font-bold transition duration-200 no-underline shadow-sm" onclick="return confirm('Yakin ingin menghapus jasa ini?')">
                                    Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
<?php include 'footer.php'; ?>