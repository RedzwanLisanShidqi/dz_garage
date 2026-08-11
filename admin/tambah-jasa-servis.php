<?php
session_start();
include '../config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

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
    
    <div class="bg-[#1e293b] p-6 sm:p-8 rounded-xl shadow-xl border-t-4 border-[#f1c40f]">
        <div class="mb-6">
            <h4 class="text-xl font-bold text-[#f1c40f]">Tambah Paket Jasa Baru</h4>
            <p class="text-slate-400 text-xs mt-1">Masukkan rincian paket layanan baru untuk bengkel DZ GARAGE.</p>
        </div>

        <form action="proses-jasa.php" method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1">Nama Paket :</label>
                <input type="text" name="nama_jasa" placeholder="Contoh: Servis CVT Motor Matic Besar" required 
                       class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] outline-none p-3 rounded-lg text-sm transition">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1">Keterangan Layanan :</label>
                <textarea name="keterangan" placeholder="Contoh: Pembersihan menggunakan chemical, pelumasan part CVT, dll." rows="4" required 
                          class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] outline-none p-3 rounded-lg text-sm transition"></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1">Harga (Rp) :</label>
                <input type="number" name="harga" placeholder="Contoh: 100000" required 
                       class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] outline-none p-3 rounded-lg text-sm transition">
            </div>
            
            <div class="flex items-center gap-3 pt-3 border-t border-slate-700">
                <button type="submit" name="simpan" class="bg-[#f1c40f] hover:bg-[#d4af37] text-[#1a1a1a] px-5 py-2.5 rounded-lg text-sm font-bold transition duration-200 shadow-md">
                    Simpan Jasa
                </button>
                <a href="jasa-servis.php" class="bg-[#334155] hover:bg-[#475569] text-white px-5 py-2.5 rounded-lg text-sm font-bold transition duration-200 no-underline text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
<?php include 'footer.php'; ?>