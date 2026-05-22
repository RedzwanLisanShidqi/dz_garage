<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != "pelanggan") { 
    header("location:../login.php"); exit;
}

$id_user = $_SESSION['id_user'];

$sql = "SELECT booking.*, jasa_servis.nama_jasa, jasa_servis.harga as harga_asli 
        FROM booking 
        JOIN jasa_servis ON booking.id_jasa = jasa_servis.id_jasa 
        WHERE booking.id_user = '$id_user' 
        ORDER BY tgl_booking DESC";

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Booking - DZ GARAGE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .badge { padding: 4px 10px; border-radius: 6px; color: white; font-size: 10px; font-weight: bold; display: inline-block; text-transform: uppercase; }
        .bg-pending { background: #64748b; }
        .bg-verified { background: #3498db; }
        .bg-menunggu { background: #8b5cf6; }
        .bg-lunas { background: #10b981; }
        .bg-rejected { background: #e74c3c; }
        .btn-sm { padding: 6px 12px; font-size: 11px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block; transition: all 0.2s; }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen">

    <?php include 'navbar.php'; ?>

    <div class="max-w-7xl mx-auto px-4 py-6 sm:py-10">
        
        <div class="bg-[#1e293b] p-6 rounded-xl shadow-lg border-l-4 border-[#f1c40f] mb-8">
            <h3 class="text-xl sm:text-2xl font-bold text-[#f1c40f]">Riwayat Booking Anda</h3>
            <p class="text-slate-400 text-sm mt-1">Pantau status reservasi dan lakukan pembayaran tepat waktu.</p>
        </div>

        <div class="bg-[#1e293b] rounded-xl overflow-hidden shadow-2xl border-t-2 border-[#3498db]">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse bg-[#1e293b]">
                    <thead>
                        <tr class="bg-[#0f172a] text-[#f1c40f] text-xs font-bold tracking-wider uppercase border-b border-slate-700/50">
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Layanan</th>
                            <th class="p-4">Biaya</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-slate-300">
                        <?php if(mysqli_num_rows($query) > 0) : ?>
                            <?php while($row = mysqli_fetch_assoc($query)) : 
                                $s = strtolower(trim($row['status']));
                                $dibayar = (int)$row['total_bayar'];
                                $total_asli = (int)$row['harga_asli'];
                                $sisa = $total_asli - $dibayar;
                                $isJasaBooking = (strpos(strtolower($row['nama_jasa']), 'booking') !== false);
                            ?>
                            <tr class="hover:bg-slate-700/40 border-b border-slate-700/50 transition duration-150">
                                <td class="p-4">
                                    <span class="font-semibold text-slate-200"><?= date('d M Y', strtotime($row['tgl_booking'])); ?></span>
                                </td>
                                <td class="p-4">
                                    <div class="font-bold text-slate-100"><?= htmlspecialchars($row['nama_motor']); ?></div>
                                    <div class="text-xs text-[#3498db] mt-0.5"><?= htmlspecialchars($row['nama_jasa']); ?></div>
                                </td>
                                <td class="p-4">
                                    <?php if($dibayar > 0) : ?>
                                        <span class="text-[#10b981] font-bold text-xs block">DP Masuk: Rp <?= number_format($dibayar, 0, ',', '.'); ?></span>
                                        <?php if($sisa > 0) : ?>
                                            <span class="text-red-400 text-[10px] block mt-0.5">Sisa Pelunasan: Rp <?= number_format($sisa, 0, ',', '.'); ?></span>
                                        <?php else: ?>
                                            <span class="text-slate-400 text-[10px] block mt-0.5">(Lunas 100%)</span>
                                        <?php endif; ?>
                                    <?php else : ?>
                                        <span class="font-extrabold text-[#f1c40f] text-sm">Rp <?= number_format($total_asli, 0, ',', '.'); ?></span>
                                        <?php if ($isJasaBooking) : ?>
                                            <span class="block text-[10px] text-slate-400 mt-0.5">(Wajib Lunas)</span>
                                        <?php else : ?>
                                            <span class="block text-[10px] text-slate-400 mt-0.5">(Min. DP: Rp <?= number_format($total_asli * 0.25, 0, ',', '.'); ?>)</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 text-center">
                                    <?php 
                                        if($s == 'pending' || $s == '') echo '<span class="badge bg-pending">Menunggu Konfirmasi</span>';
                                        elseif($s == 'verified') echo '<span class="badge bg-verified">Siap Dibayar</span>';
                                        elseif($s == 'rejected') echo '<span class="badge bg-rejected">Ditolak</span>';
                                        elseif($s == 'menunggu_verifikasi') echo '<span class="badge bg-menunggu">Menunggu Verifikasi</span>';
                                        elseif($s == 'lunas') echo '<span class="badge bg-lunas">Pembayaran Terverifikasi</span>';
                                    ?>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex gap-1.5 justify-center items-center flex-wrap">
                                        <?php if($s == 'lunas') : ?>
                                            <a href="detail-booking-user.php?id=<?= $row['id_booking']; ?>" class="btn-sm bg-[#3498db] hover:bg-[#2980b9] text-white">Detail Antrean</a>
                                        <?php elseif($s == 'verified') : ?>
                                            <a href="pembayaran.php?id=<?= $row['id_booking']; ?>" class="btn-sm bg-[#10b981] hover:bg-emerald-600 text-white shadow-sm">💳 Bayar DP</a>
                                        <?php elseif($s == 'rejected') : ?>
                                            <a href="hapus-riwayat.php?id=<?= $row['id_booking']; ?>" class="btn-sm bg-slate-600 hover:bg-slate-500 text-white" onclick="return confirm('Hapus riwayat penolakan ini?')">🗑️ Hapus</a>
                                        <?php else : ?>
                                            <span class="text-[11px] text-slate-500 italic font-medium">-</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr class="bg-[#1e293b] border-none">
                                <td colspan="5" class="text-center py-12 text-slate-500 italic font-medium tracking-wide">Belum ada riwayat booking.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>