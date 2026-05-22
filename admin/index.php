<?php
session_start();
include '../config/koneksi.php';

// Proteksi halaman agar hanya admin yang bisa masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") { 
    header("location:../login.php"); 
    exit;
}

// =========================================================================
// QUERY NOTIFIKASI ADMIN AWAL (Saat halaman pertama kali dimuat)
// =========================================================================
// Hitung data booking baru (notif_admin = 1)
$query_notif = mysqli_query($conn, "SELECT 
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status = 'menunggu_verifikasi' THEN 1 ELSE 0 END) as verifikasi,
    COUNT(*) as total 
    FROM booking WHERE notif_admin = 1");

$data_notif = mysqli_fetch_assoc($query_notif);
$total_pending = $data_notif['pending'] ?? 0;
$total_verifikasi = $data_notif['verifikasi'] ?? 0;
$total_notif_admin = $data_notif['total'] ?? 0;

include 'header.php';
?>

    <?php 
    // Memanggil navbar universal yang sudah rapi
    include 'navbar.php'; 
    ?>

    <div class="max-w-7xl mx-auto px-4 py-6 sm:py-10">
        
        <div class="bg-[#1e293b] p-6 rounded-xl shadow-lg border-l-4 border-[#3498db] mb-8">
            <h3 class="text-xl sm:text-2xl font-bold text-[#f1c40f]">Selamat Datang, Admin DZ Garage!</h3>
            <p class="text-slate-400 text-sm sm:text-base mt-1">Gunakan menu di bawah untuk mengelola operasional bengkel secara real-time.</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <a href="manajemen-booking.php" class="relative menu-card bg-[#1e293b] p-6 rounded-xl shadow-md border-t-4 border-[#3498db] text-center no-underline text-inherit hover:translate-y-[-6px] hover:shadow-xl hover:border-[#f1c40f] block group">
                
                <div id="badge-container-atas" class="<?= ($total_notif_admin > 0) ? 'flex' : 'hidden'; ?> absolute -top-3 -right-2 h-6 w-6 items-center justify-center">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                    <span id="badge-angka-atas" class="relative inline-flex rounded-full h-6 w-6 bg-rose-600 text-[11px] font-bold text-white flex items-center justify-center shadow-md border border-slate-900">
                        <?= $total_notif_admin; ?>
                    </span>
                </div>

                <div class="text-4xl sm:text-5xl mb-3 transform group-hover:scale-110 transition duration-200">📅</div>
                <h4 class="text-base sm:text-lg font-bold text-slate-200 group-hover:text-[#f1c40f] transition duration-200 tracking-wide">List Booking</h4>
                
                <div id="keterangan-notif-box">
                    <?php if ($total_notif_admin > 0) : ?>
                        <p class="text-xs text-rose-400 font-semibold mt-1 animate-pulse">
                            ⚠️ <?= $total_pending; ?> Baru &bull; <?= $total_verifikasi; ?> Bukti Bayar
                        </p>
                    <?php else : ?>
                        <p class="text-xs text-slate-400 mt-1">Cek antrean & approval data</p>
                    <?php endif; ?>
                </div>
            </a>
            
            <a href="stok-barang.php" class="menu-card bg-[#1e293b] p-6 rounded-xl shadow-md border-t-4 border-[#3498db] text-center no-underline text-inherit hover:translate-y-[-6px] hover:shadow-xl hover:border-[#f1c40f] block group">
                <div class="text-4xl sm:text-5xl mb-3 transform group-hover:scale-110 transition duration-200">📦</div>
                <h4 class="text-base sm:text-lg font-bold text-slate-200 group-hover:text-[#f1c40f] transition duration-200 tracking-wide">Stok Barang</h4>
                <p class="text-xs text-slate-400 mt-1">Kelola sparepart & inventory</p>
            </a>
            
            <a href="jasa-servis.php" class="menu-card bg-[#1e293b] p-6 rounded-xl shadow-md border-t-4 border-[#3498db] text-center no-underline text-inherit hover:translate-y-[-6px] hover:shadow-xl hover:border-[#f1c40f] block group">
                <div class="text-4xl sm:text-5xl mb-3 transform group-hover:scale-110 transition duration-200">🛠️</div>
                <h4 class="text-base sm:text-lg font-bold text-slate-200 group-hover:text-[#f1c40f] transition duration-200 tracking-wide">Jasa Servis</h4>
                <p class="text-xs text-slate-400 mt-1">Atur paket & harga layanan</p>
            </a>
            
            <a href="laporan.php" class="menu-card bg-[#1e293b] p-6 rounded-xl shadow-md border-t-4 border-[#3498db] text-center no-underline text-inherit hover:translate-y-[-6px] hover:shadow-xl hover:border-[#f1c40f] block group">
                <div class="text-4xl sm:text-5xl mb-3 transform group-hover:scale-110 transition duration-200">💰</div>
                <h4 class="text-base sm:text-lg font-bold text-slate-200 group-hover:text-[#f1c40f] transition duration-200 tracking-wide">Laporan Cuan</h4>
                <p class="text-xs text-slate-400 mt-1">Rekap data omset pendapatan</p>
            </a>

        </div>
    </div>

</body>
</html>