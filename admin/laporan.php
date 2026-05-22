<?php
session_start();
include '../config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

// 1. Hitung Total Keuntungan Keseluruhan
$total_semua = mysqli_query($conn, "SELECT SUM(total_bayar) as total FROM booking WHERE status = 'lunas'");
$data_total = mysqli_fetch_assoc($total_semua);

// 2. Ambil data keuntungan per bulan
$laporan_bulanan = mysqli_query($conn, "SELECT 
    DATE_FORMAT(tgl_booking, '%M %Y') as bulan_label, 
    DATE_FORMAT(tgl_booking, '%Y-%m') as bulan_val,
    SUM(total_bayar) as untung_bersih,
    COUNT(id_booking) as total_unit
    FROM booking 
    WHERE status = 'lunas' 
    GROUP BY bulan_label 
    ORDER BY tgl_booking DESC");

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
            <h3 class="text-xl sm:text-2xl font-bold text-[#f1c40f]">Laporan Keuangan & Penjualan</h3>
            <p class="text-slate-400 text-sm mt-1">Pantau performa bisnis DZ Garage kamu secara berkala.</p>
        </div>
        <a href="index.php" class="bg-[#334155] hover:bg-[#475569] text-white px-4 py-2 rounded-lg text-sm font-bold transition duration-200 no-underline self-end sm:self-center">
            &larr; Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
        <div class="bg-[#1e293b] p-6 rounded-xl shadow-xl border-b-4 border-[#f1c40f]">
            <p class="text-sm font-semibold text-slate-400 m-0">Total Keuntungan (Lunas)</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#f1c40f] mt-2 mb-0 tracking-wide">
                Rp <?= number_format($data_total['total'] ?? 0, 0, ',', '.'); ?>
            </h2>
        </div>
        
        <div class="bg-[#1e293b] p-6 rounded-xl shadow-xl border-l-4 border-emerald-500">
            <p class="text-sm font-semibold text-slate-400 m-0">Status Bisnis</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-emerald-400 mt-2 mb-0 tracking-wide">
                Sangat Baik
            </h2>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="p-5 border-b border-slate-100 bg-slate-50/80">
            <h4 class="text-base font-extrabold text-[#1e293b] m-0 tracking-wide uppercase">Detail Laporan Bulanan</h4>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#1a1a1a] border-b border-slate-700 text-[#f1c40f] text-xs font-bold tracking-wider">
                        <th class="p-4">BULAN</th>
                        <th class="p-4 text-center w-40">JUMLAH UNIT</th>
                        <th class="p-4 w-64">TOTAL PENDAPATAN</th>
                        <th class="p-4 text-center w-52">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm text-slate-800">
                    <?php while($row = mysqli_fetch_assoc($laporan_bulanan)) : ?>
                    <tr class="hover:bg-slate-50 transition duration-150">
                        <td class="p-4 font-extrabold text-[#1e293b] text-base tracking-wide">
                            <?= $row['bulan_label']; ?>
                        </td>
                        
                        <td class="p-4 text-center font-bold text-slate-600">
                            <?= $row['total_unit']; ?> Unit
                        </td>
                        
                        <td class="p-4 font-extrabold text-emerald-600 text-base">
                            Rp <?= number_format($row['untung_bersih'], 0, ',', '.'); ?>
                        </td>
                        
                        <td class="p-4 text-center">
                            <a href="export-excel.php?bulan=<?= $row['bulan_val']; ?>&nama=<?= $row['bulan_label']; ?>" 
                               class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-md text-xs font-bold transition duration-200 no-underline shadow-sm inline-flex items-center gap-1.5">
                                📩 Download Excel
                            </a>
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