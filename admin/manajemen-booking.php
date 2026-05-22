<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

// QUERY: Mengambil data booking beserta harga asli jasa untuk perhitungan sisa
$sql = "SELECT booking.*, jasa_servis.nama_jasa, jasa_servis.harga as harga_asli, users.nama 
        FROM booking 
        JOIN jasa_servis ON booking.id_jasa = jasa_servis.id_jasa 
        JOIN users ON booking.id_user = users.id_user 
        ORDER BY tgl_booking DESC"; 

$query = mysqli_query($conn, $sql);

include 'header.php';
include 'navbar.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen">

<div class="max-w-7xl mx-auto px-4 py-6 sm:py-10">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-[#1e293b] p-6 rounded-xl shadow-lg border-l-4 border-[#0ea5e9] gap-4 mb-8">
        <div>
            <h3 class="text-xl sm:text-2xl font-bold text-[#fbbf24]">Daftar Antrean & Pembayaran</h3>
            <p class="text-slate-400 text-sm mt-1">Kelola pendaftaran, verifikasi bukti transfer, dan rekap data booking.</p>
        </div>
        <a href="index.php" class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded-lg text-sm font-bold transition duration-200 no-underline self-end sm:self-center border border-slate-600">
            &larr; Kembali
        </a>
    </div>
    
    <div class="bg-[#1e293b] rounded-xl overflow-hidden shadow-2xl border-t-2 border-[#0ea5e9]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse bg-[#1e293b]">
                <thead>
                    <tr class="bg-[#0f172a] text-[#fbbf24] text-xs font-bold tracking-wider uppercase border-b border-slate-700/50">
                        <th class="p-4 text-center w-16">NO</th>
                        <th class="p-4">PELANGGAN</th>
                        <th class="p-4">MOTOR & LAYANAN</th>
                        <th class="p-4 text-center w-52">PEMBAYARAN</th>
                        <th class="p-4 text-center w-40">STATUS</th>
                        <th class="p-4 text-center w-64">AKSI</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-300 bg-[#1e293b]">
                    <?php 
                    if(mysqli_num_rows($query) > 0) :
                        while($row = mysqli_fetch_assoc($query)) : 
                            $s = strtolower(trim($row['status'])); 
                            $dibayar = (int)$row['total_bayar'];
                            $total_asli = (int)$row['harga_asli'];
                            $sisa = $total_asli - $dibayar;
                            $isJasaBooking = (strpos(strtolower($row['nama_jasa']), 'booking') !== false);
                    ?>
                    <tr class="hover:bg-slate-700/40 border-b border-slate-700/50 transition duration-150">
                        <td class="p-4 text-center font-extrabold text-[#fbbf24] text-base">
                            <?= ($row['no_antrean'] && $s == 'lunas') ? $row['no_antrean'] : '-'; ?>
                        </td>
                        <td class="p-4">
                            <div class="font-extrabold text-slate-100 tracking-wide text-sm sm:text-base"><?= strtoupper(htmlspecialchars($row['nama'])); ?></div>
                            <div class="text-slate-400 font-mono text-xs mt-0.5"><?= $row['id_booking']; ?></div>
                        </td>
                        <td class="p-4">
                            <div class="font-bold text-slate-200"><?= htmlspecialchars($row['nama_motor']); ?></div>
                            <div class="text-[#0ea5e9] text-xs font-medium mt-0.5"><?= htmlspecialchars($row['nama_jasa']); ?></div>
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <?php if ($dibayar === 0) : ?>
                                    <span class="text-[#0ea5e9] font-extrabold text-sm">Rp <?= number_format($total_asli, 0, ',', '.'); ?></span>
                                    <?php if ($isJasaBooking) : ?>
                                        <span class="text-amber-500/90 text-[10px] font-semibold bg-amber-950/30 px-1.5 py-0.5 rounded border border-amber-900/30 mt-1">Wajib Lunas</span>
                                    <?php else : ?>
                                        <span class="text-emerald-400 text-[10px] font-semibold bg-emerald-950/30 px-1.5 py-0.5 rounded border border-emerald-900/30 mt-1">Minimal DP: Rp <?= number_format($total_asli * 0.25, 0, ',', '.'); ?></span>
                                    <?php endif; ?>
                                <?php else : ?>
                                    <?php if($sisa > 0 && ($s == 'menunggu_verifikasi' || $s == 'lunas')) : ?>
                                        <span class="text-[#0ea5e9] font-extrabold text-sm">Rp <?= number_format($total_asli, 0, ',', '.'); ?></span>
                                        <span class="text-emerald-400 text-[11px] font-bold bg-emerald-950/40 px-2 py-0.5 rounded border border-emerald-900/40 mt-1">Masuk DP: Rp <?= number_format($dibayar, 0, ',', '.'); ?></span>
                                        <span class="text-rose-400 text-[10px] font-medium mt-0.5">Sisa: Rp <?= number_format($sisa, 0, ',', '.'); ?></span>
                                    <?php else : ?>
                                        <span class="text-emerald-500 font-extrabold text-sm">Rp <?= number_format($dibayar, 0, ',', '.'); ?></span>
                                        <span class="text-slate-500 text-[10px] font-medium mt-0.5">(Lunas Berhasil)</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="p-4 text-center">
                            <?php 
                            if($s == 'pending' || $s == '') echo '<span class="bg-slate-700 text-slate-300 text-[10px] font-extrabold px-3 py-1.5 rounded-md inline-block w-28 tracking-wide">MENUNGGU ACC</span>';
                            elseif($s == 'verified') echo '<span class="bg-blue-600 text-white text-[10px] font-extrabold px-3 py-1.5 rounded-md inline-block w-28 tracking-wide">SIAP BAYAR</span>';
                            elseif($s == 'menunggu_verifikasi') echo '<span class="bg-purple-600 text-white text-[10px] font-extrabold px-3 py-1.5 rounded-md inline-block w-28 tracking-wide">CEK BUKTI</span>';
                            elseif($s == 'lunas') echo '<span class="bg-emerald-600 text-white text-[10px] font-extrabold px-3 py-1.5 rounded-md inline-block w-28 tracking-wide">LUNAS DP</span>';
                            elseif($s == 'rejected') echo '<span class="bg-rose-600 text-white text-[10px] font-extrabold px-3 py-1.5 rounded-md inline-block w-28 tracking-wide">DITOLAK</span>';
                            else echo '<span class="bg-slate-600 text-white text-[10px] font-extrabold px-3 py-1.5 rounded-md inline-block w-28 tracking-wide">'.strtoupper($s).'</span>'; 
                            ?>
                        </td>
                        <td class="p-4">
                            <div class="flex gap-1.5 justify-center items-center flex-wrap">
                                <a href="detail-booking.php?id=<?= $row['id_booking']; ?>" class="bg-[#fbbf24] hover:bg-[#f59e0b] text-slate-900 p-2 rounded-md font-bold transition text-xs" title="Detail Booking">ℹ️</a>
                                
                                <?php if($s == 'pending' || $s == '') : ?>
                                    <a href="acc-booking.php?id=<?= $row['id_booking']; ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-md text-xs font-bold transition shadow-sm">ACC</a>
                                    <button onclick="tolakBooking('<?= $row['id_booking']; ?>')" class="bg-orange-600 hover:bg-orange-700 text-white px-3 py-1.5 rounded-md text-xs font-bold transition shadow-sm">TOLAK</button>
                                
                                <?php elseif($s == 'menunggu_verifikasi') : ?>
                                    <a href="acc-bayar.php?id=<?= $row['id_booking']; ?>" class="bg-purple-600 hover:bg-purple-700 text-white px-2.5 py-1.5 rounded-md text-xs font-bold transition shadow-sm">VERIFIKASI</a>
                                    <button onclick="tolakBayar('<?= $row['id_booking']; ?>')" class="bg-orange-600 hover:bg-orange-700 text-white px-3 py-1.5 rounded-md text-xs font-bold transition shadow-sm">TOLAK</button>
                                
                                <?php elseif($s == 'lunas' || $s == 'rejected') : ?>
                                    <a href="hapus-permanen.php?id=<?= $row['id_booking']; ?>" class="bg-rose-600/20 hover:bg-rose-600 text-rose-400 hover:text-white px-3 py-1.5 rounded-md text-xs font-bold transition border border-rose-500/30 shadow-sm" onclick="return confirm('Hapus permanen data ini?')">🗑️ HAPUS</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr class="bg-[#1e293b] border-none">
                        <td colspan="6" class="p-12 text-center text-slate-500 italic font-medium tracking-wide border-none">Belum ada riwayat booking.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<form id="form-tolak-booking" action="tolak-booking.php" method="POST" style="display:none;">
    <input type="hidden" name="id_booking" id="id-booking-form1">
    <input type="hidden" name="alasan" id="alasan-form1">
</form>

<form id="form-tolak-bayar" action="tolak-bayar.php" method="POST" style="display:none;">
    <input type="hidden" name="id_booking" id="id-booking-form2">
    <input type="hidden" name="alasan" id="alasan-form2">
</form>

<script>
function tolakBooking(id) {
    var alasan = prompt("Masukkan alasan penolakan booking:");
    if (alasan != null && alasan != "") {
        document.getElementById('id-booking-form1').value = id;
        document.getElementById('alasan-form1').value = alasan;
        document.getElementById('form-tolak-booking').submit();
    }
}

function tolakBayar(id) {
    var alasan = prompt("Masukkan alasan menolak bukti transfer:");
    if (alasan != null && alasan != "") {
        document.getElementById('id-booking-form2').value = id;
        document.getElementById('alasan-form2').value = alasan;
        document.getElementById('form-tolak-bayar').submit();
    }
}
</script>
</body>
</html>
<?php include 'footer.php'; ?>