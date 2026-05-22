<?php
session_start();
include '../config/koneksi.php';

// Proteksi Pelanggan
if (!isset($_SESSION['role']) || $_SESSION['role'] != "pelanggan") { 
    header("location:../login.php"); 
    exit; 
}

// Jika tidak ada ID di URL, kembalikan ke halaman status
if (!isset($_GET['id'])) {
    header("location:status-booking.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$id_user = $_SESSION['id_user']; // Ambil ID user yang sedang login

// Pastikan user hanya bisa melihat detail booking miliknya sendiri
$query = mysqli_query($conn, "SELECT booking.*, jasa_servis.nama_jasa, jasa_servis.harga as harga_paket, users.nama 
                              FROM booking 
                              JOIN jasa_servis ON booking.id_jasa = jasa_servis.id_jasa 
                              JOIN users ON booking.id_user = users.id_user 
                              WHERE booking.id_booking = '$id' AND booking.id_user = '$id_user'");

$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan (atau mencoba akses ID milik orang lain)
if (!$data) {
    echo "<script>alert('Data tiket tidak ditemukan atau akses ditolak!'); window.location='status-booking.php';</script>";
    exit;
}

// Logika tampilan total pembayaran
$total_tampil = ($data['total_bayar'] > 0) ? $data['total_bayar'] : $data['harga_paket'];

// Cek apakah ada nomor antrean
$no_antrean = (!empty($data['no_antrean'])) ? $data['no_antrean'] : 'MENUNGGU';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket Antrean - DZ GARAGE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .badge { padding: 4px 12px; border-radius: 6px; color: white !important; font-size: 11px; text-transform: uppercase; font-weight: bold; }
        .status-pending { background: #64748b; }
        .status-verified { background: #3498db; }
        .status-menunggu_verifikasi { background: #8b5cf6; }
        .status-lunas { background: #10b981; }
        .status-rejected { background: #e74c3c; }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen flex items-center justify-center p-4">
    
    <div class="max-w-md w-full bg-[#1e293b] p-8 rounded-2xl shadow-2xl border-t-4 border-[#f1c40f]">
        
        <h2 class="text-center font-bold text-2xl mb-1 text-[#f1c40f]">E-Ticket Antrean</h2>
        <p class="text-center text-slate-400 text-xs mb-6 tracking-widest">DZ GARAGE USER</p>
        
        <div class="text-center bg-[#0f172a] p-6 rounded-xl mb-6 border border-slate-700/50 shadow-inner">
            <p class="text-[10px] text-slate-400 uppercase tracking-widest mb-1">Nomor Antrean Anda</p>
            
            <?php if($no_antrean == 'MENUNGGU') : ?>
                <h1 class="text-5xl font-black text-slate-600">-</h1>
                <p class="text-xs text-rose-400 mt-3 font-medium">Selesaikan pelunasan untuk mendapat antrean</p>
            <?php else : ?>
                <h1 class="text-6xl font-black text-[#f1c40f]">#<?= $no_antrean ?></h1>
                <p class="text-xs text-emerald-400 mt-2 font-medium">Tunjukkan e-ticket ini kepada mekanik</p>
            <?php endif; ?>
        </div>

        <div class="space-y-4 text-sm text-slate-300">
            <div class="flex justify-between items-start border-b border-slate-700/50 pb-2 gap-4">
                <span class="text-slate-500 shrink-0">ID Booking</span>
                <span class="font-bold text-slate-100 text-right"><?= $data['id_booking'] ?></span>
            </div>
            <div class="flex justify-between items-start border-b border-slate-700/50 pb-2 gap-4">
                <span class="text-slate-500 shrink-0">Tanggal</span>
                <span class="font-bold text-slate-100 text-right"><?= date('d M Y', strtotime($data['tgl_booking'])) ?></span>
            </div>
            <div class="flex justify-between items-start border-b border-slate-700/50 pb-2 gap-4">
                <span class="text-slate-500 shrink-0">Atas Nama</span>
                <span class="font-bold text-slate-100 text-right"><?= strtoupper($data['nama']) ?></span>
            </div>
            <div class="flex justify-between items-start border-b border-slate-700/50 pb-2 gap-4">
                <span class="text-slate-500 shrink-0">Unit Motor</span>
                <span class="font-bold text-slate-100 text-right"><?= $data['nama_motor'] ?></span>
            </div>
            <div class="flex justify-between items-start border-b border-slate-700/50 pb-2 gap-4">
                <span class="text-slate-500 shrink-0">Layanan</span>
                <span class="font-bold text-[#3498db] text-right leading-snug"><?= $data['nama_jasa'] ?></span>
            </div>
            <div class="flex justify-between items-start border-b border-slate-700/50 pb-2 gap-4">
                <span class="text-slate-500 shrink-0">Total Bayar</span>
                <span class="font-bold text-emerald-400 text-lg text-right">Rp <?= number_format($total_tampil, 0, ',', '.') ?></span>
            </div>
            <div class="flex justify-between items-center pt-1 gap-4">
                <span class="text-slate-500 shrink-0">Status</span>
                <span class="badge status-<?= $data['status'] ?> text-right">
                    <?= ($data['status'] == 'lunas') ? 'TERVERIFIKASI' : str_replace('_', ' ', strtoupper($data['status'])) ?>
                </span>
            </div>
        </div>

        <a href="status-booking.php" class="block text-center text-slate-400 text-sm mt-8 font-bold hover:text-white transition duration-200">
            &larr; Kembali ke Status Booking
        </a>
    </div>
</body>
</html>