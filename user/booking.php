<?php
session_start();
include '../config/koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['role']) || $_SESSION['role'] != "pelanggan") { 
    header("location:../login.php"); 
    exit;
}

$id_jasa = $_GET['id'];
// Ambil data layanan berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM jasa_servis WHERE id_jasa = '$id_jasa'");
$data = mysqli_fetch_assoc($query);

// Tentukan apakah ini "Jasa Booking Saja"
$isJasaBooking = (strpos(strtolower($data['nama_jasa']), 'booking') !== false);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - DZ GARAGE</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        /* CSS untuk memaksa ikon kalender menjadi putih */
        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1) hue-rotate(180deg) brightness(1.5);
            cursor: pointer;
        }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen flex flex-col">

    <nav class="flex flex-col sm:flex-row justify-between items-center p-4 bg-[#1a1a1a] text-white gap-3 sm:gap-0" style="border-bottom: 3px solid #f1c40f;">
        <h2 class="text-xl font-bold tracking-wide text-center sm:text-left">
            DZ <span style="color: var(--primary, #3498db);">GARAGE</span> <span class="text-[#f1c40f] text-sm sm:text-base block sm:inline-block">USER</span>
        </h2>
        <div class="flex items-center gap-3 justify-center">
            <span class="text-sm">Halo, <strong class="text-[#f1c40f]"><?= $_SESSION['nama']; ?></strong></span>
            <a href="index.php" class="bg-[#e67e22] hover:bg-[#d35400] text-white px-4 py-1.5 rounded text-xs sm:text-sm font-semibold transition duration-200 shadow-md">
                &larr; Kembali
            </a>
        </div>
    </nav>

    <div class="flex-1 flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-xl bg-[#1e293b] p-6 sm:p-8 rounded-2xl shadow-2xl border border-slate-700/50">
            
            <div class="mb-5">
                <h3 class="text-xl font-bold text-[#f1c40f] tracking-wide">Form Booking Servis</h3>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">Isi detail kendaraan Anda untuk memesan antrean.</p>
            </div>
            
            <hr class="border-slate-700 mb-6">
            
            <form action="proses-booking.php" method="POST" class="space-y-5">
                <input type="hidden" name="id_jasa" value="<?= $id_jasa; ?>">
                
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">Layanan yang Dipilih:</label>
                    <input type="text" value="<?= $data['nama_jasa']; ?>" disabled 
                           class="w-full bg-[#111827] text-slate-400 font-medium p-3 border border-slate-700 rounded-xl cursor-not-allowed text-sm">
                </div>

                <div class="p-4 bg-[#1e261f] border-l-4 <?php echo $isJasaBooking ? 'border-[#e67e22]' : 'border-[#2ecc71;]'; ?> rounded-xl shadow-inner">
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        <strong class="text-slate-200 text-sm block mb-1">📋 Estimasi Transaksi:</strong>
                        Harga Asli Layanan: <span class="text-white font-semibold">Rp <?= number_format($data['harga'], 0, ',', '.'); ?></span><br>
                        
                        <?php if ($isJasaBooking): ?>
                            <span class="text-[#e67e22] font-bold text-xs inline-block mt-1">Kategori: Booking Slot Saja (Wajib Lunas)</span>
                            <span class="text-lg font-extrabold text-[#f1c40f] block mt-2">Total Bayar: Rp <?= number_format($data['harga'], 0, ',', '.'); ?></span>
                        <?php else: ?>
                            <span class="text-[#2ecc71] font-bold text-xs inline-block mt-1">Kategori: Paket Jasa Servis (DP 25%)</span>
                            <span class="text-lg font-extrabold text-[#f1c40f] block mt-2">Total Uang Muka: Rp <?= number_format($data['harga'] * 0.25, 0, ',', '.'); ?></span>
                        <?php endif; ?>
                    </p>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">Unit / Tipe Motor Anda:</label>
                    <input type="text" name="nama_motor" 
                           placeholder="Contoh: Honda Vario 150 CBS / Yamaha NMAX 2023" required 
                           class="w-full bg-[#0f172a] text-white p-3 border border-slate-700 rounded-xl focus:border-[#f1c40f] focus:ring-1 focus:ring-[#f1c40f] outline-none transition text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">Tanggal Rencana Datang:</label>
                    <input type="date" name="tgl_booking" min="<?= date('Y-m-d'); ?>" required 
                           class="w-full bg-[#0f172a] text-white p-3 border border-slate-700 rounded-xl focus:border-[#f1c40f] focus:ring-1 focus:ring-[#f1c40f] outline-none transition text-sm">
                </div>

                <div class="pt-2">
                    <button type="submit" name="submit_booking" 
                            class="w-full bg-[#3498db] hover:bg-[#2980b9] text-white py-3 px-6 rounded-xl font-bold tracking-wide transition duration-200 shadow-md">
                        Ajukan Booking Ke Admin
                    </button>
                    
                    <a href="index.php" class="block text-center text-sm font-semibold text-[#e67e22] hover:text-[#d35400] mt-4 transition duration-150">
                        &larr; Batalkan Pendaftaran
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>