<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($conn)) { include '../config/koneksi.php'; }

$id_user_nav = $_SESSION['id_user'] ?? 0;
$notif_user_nav = 0;

if ($id_user_nav) {
    // MODIFIKASI: Hanya hitung notifikasi yang statusnya SUDAH BUKAN 'pending'
    // Sehingga, saat user baru submit (status pending), titik merah tidak muncul.
    $query_nav = mysqli_query($conn, "SELECT COUNT(*) as total 
                                      FROM booking 
                                      WHERE id_user = '$id_user_nav' 
                                      AND notif_user = 0 
                                      AND status != 'pending'");
    if ($query_nav) {
        $data_nav = mysqli_fetch_assoc($query_nav);
        $notif_user_nav = $data_nav['total'];
    }
}
?>

<nav id="global-navbar" class="flex flex-col sm:flex-row justify-between items-center p-4 bg-[#1a1a1a] text-white gap-3 sm:gap-0" style="border-bottom: 3px solid #f1c40f;">
    <a href="index.php" class="flex items-baseline gap-1 no-underline">
        <span class="text-white font-extrabold text-xl sm:text-2xl tracking-wide">DZ</span>
        <span class="text-[#f1c40f] font-extrabold text-xl sm:text-2xl tracking-wide">GARAGE</span>
        <span class="text-[#f1c40f] font-bold text-xs sm:text-sm ml-1 tracking-wider uppercase">USER</span>
    </a>
    <div class="flex items-center gap-3">
        <span class="text-sm">Halo, <strong class="text-[#f1c40f]"><?= htmlspecialchars($_SESSION['nama'] ?? 'Pelanggan'); ?></strong></span>
        
        <a href="status-booking.php" class="relative inline-flex items-center bg-[#334155] hover:bg-[#475569] text-white px-4 py-1.5 rounded text-xs font-semibold transition duration-200">
            Status Booking
            <span id="notif-dot-container">
                <?php if ($notif_user_nav > 0) : ?>
                    <div class="absolute -top-1 -right-1 flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-rose-600"></span>
                    </div>
                <?php endif; ?>
            </span>
        </a>
        <a href="index.php" class="bg-[#e67e22] hover:bg-[#d35400] text-white px-4 py-1.5 rounded text-xs font-semibold">&larr; Kembali</a>
    </div>
</nav>

<script>
    let isRefreshing = false;

    function cekNotifGlobalUser() {
        if (isRefreshing) return;

        fetch('cek-notif-user.php')
        .then(res => res.json())
        .then(data => {
            // Kita filter juga di sini: hanya alert jika status bukan pending
            let relevantNotifs = data.data.filter(item => item.status !== 'pending');
            
            if (relevantNotifs.length > 0 && !isRefreshing) {
                isRefreshing = true;

                relevantNotifs.forEach(item => {
                    if (item.status === 'verified') {
                        alert("🔔 DZ GARAGE:\nBooking kamu di-ACC! Silakan cek Status Booking untuk bayar DP.");
                    } else if (item.status === 'lunas') {
                        alert("🔔 DZ GARAGE:\nPembayaran berhasil diverifikasi!");
                    } else if (item.status === 'rejected') {
                        alert("🔔 DZ GARAGE PENOLAKAN:\nAlasan Admin: " + item.alasan);
                    }
                });

                fetch('clear-notif.php').then(() => {
                    window.location.reload();
                });
            }
        })
        .catch(err => console.log('Error Polling User:', err));
    }

    setInterval(cekNotifGlobalUser, 3000);
</script>