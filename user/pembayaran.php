<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) { header("location:../login.php"); exit; }
if (!isset($_GET['id'])) { header("location:status-booking.php"); exit; }

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data booking + harga asli dari jasa
$sql = "SELECT booking.*, jasa_servis.nama_jasa, jasa_servis.harga as harga_asli 
        FROM booking 
        JOIN jasa_servis ON booking.id_jasa = jasa_servis.id_jasa 
        WHERE id_booking = '$id'";

$query = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($query);

if (!$data || $data['status'] == 'rejected') {
    echo "<script>alert('Data tidak ditemukan.'); window.location='status-booking.php';</script>";
    exit;
}

// LOGIKA HARGA BARU:
$isBookingSlot = (stripos($data['nama_jasa'], 'booking') !== false);
$harga_asli    = (int)$data['harga_asli'];
$sudah_dibayar = (int)$data['total_bayar'];

if ($sudah_dibayar > 0) {
    // Jika sudah pernah bayar (DP), maka sisa pelunasan
    $total_final = $harga_asli - $sudah_dibayar;
    $label_bayar = "Pelunasan Sisa Pembayaran";
} else {
    // Jika baru pertama kali bayar:
    if ($isBookingSlot) {
        $total_final = $harga_asli; // Bayar Lunas 100%
        $label_bayar = "Pembayaran Lunas (Booking Slot)";
    } else {
        $total_final = $harga_asli * 0.25; // Bayar DP 25%
        $label_bayar = "Pembayaran DP (25%)";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - DZ GARAGE</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen">
    <div class="flex items-center justify-center min-h-screen px-4 py-8">
        
        <!-- Tambah class 'relative' di card utama agar posisi tombol Kembali bisa presisi -->
        <div class="w-full max-w-md bg-[#1e293b] p-8 rounded-2xl shadow-2xl border-t-4 border-[#2ecc71] relative">
            
            <!-- TOMBOL KEMBALI POJOK KANAN ATAS -->
            <a href="status-booking.php" class="absolute top-6 right-6 text-xs font-semibold bg-[#334155] hover:bg-[#475569] text-slate-200 px-3 py-1.5 rounded-xl transition flex items-center gap-1.5 shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3 h-3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Kembali
            </a>

            <h3 class="text-xl font-bold text-left mb-1 mt-2">Form Pembayaran</h3>
            <p class="text-left text-xs text-slate-400 mb-6 font-mono">ID: <?= $data['id_booking'] ?></p>
            
            <div class="bg-[#111827] p-5 rounded-xl border border-slate-700 mb-6 text-center">
                <p class="text-xs text-slate-400 uppercase tracking-widest"><?= $label_bayar ?></p>
                <h2 class="text-3xl font-extrabold text-[#2ecc71] mt-2 mb-2">
                    Rp <?= number_format($total_final, 0, ',', '.') ?>
                </h2>
                <div class="border-t border-slate-800 pt-3 text-left mt-2">
                    <span class="text-xs text-slate-500">Transfer ke Bank BCA:</span>
                    <span class="text-lg font-bold text-[#f1c40f] block">166 080 5024</span>
                    <span class="text-xs text-slate-400">a/n Dwi Kuncoro</span>
                </div>
            </div>

            <form action="proses-pembayaran.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="id_booking" value="<?= $data['id_booking'] ?>">
                <input type="hidden" name="total_bayar" value="<?= $total_final ?>">

                <div>
                    <label class="block text-sm font-semibold mb-2">Upload Bukti Pembayaran:</label>
                    <input type="file" name="bukti_bayar" required 
                           class="w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:bg-[#334155] file:text-white bg-[#0f172a] p-2 border border-slate-700 rounded-xl cursor-pointer">
                </div>

                <button type="submit" name="upload" 
                        class="w-full bg-[#2ecc71] hover:bg-[#27ae60] text-white py-3 rounded-xl font-bold transition">
                    Kirim Bukti Pembayaran
                </button>
            </form>
        </div>

    </div>
</body>
</html>