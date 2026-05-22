<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - DZ GARAGE</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        /* FIX WARNA HEADER TABEL DAN ATURAN RESPONSIVE */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: white; }
        thead tr { background: #1a1a1a !important; }
        th { color: #f1c40f !important; padding: 15px; text-align: left; font-size: 13px; text-transform: uppercase; border: none; }
        td { padding: 12px; border-bottom: 1px solid #eee; vertical-align: middle; font-size: 14px; color: #333; }
        input, select { padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-family: inherit; }
        .btn-primary { font-weight: bold; }
        
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            display: block;
        }
    </style>

    <script>
        function cekNotifGlobalAdmin() {
            fetch('cek-notif-admin.php')
            .then(res => res.json())
            .then(data => {
                let totalBaru = parseInt(data.total);
                // Cek data lama di localStorage agar popup tidak nyepam saat pindah halaman
                let totalLama = parseInt(localStorage.getItem('dz_admin_notif_count')) || 0;

                // 1. LOGIKA POP-UP GLOBAL (Hanya muncul jika ada penambahan notif baru)
                if (totalBaru > totalLama) {
                    if (parseInt(data.pending) > 0 && parseInt(data.verifikasi) === 0) {
                        alert("🔔 DZ GARAGE ADMIN:\nAda PENGAJUAN BOOKING BARU masuk dari pelanggan!");
                    } else if (parseInt(data.verifikasi) > 0 && parseInt(data.pending) === 0) {
                        alert("🔔 DZ GARAGE ADMIN:\nAda BUKTI PEMBAYARAN BARU yang perlu diverifikasi!");
                    } else {
                        alert("🔔 DZ GARAGE ADMIN:\nAda pengajuan booking & bukti pembayaran baru masuk!");
                    }
                }
                
                // Simpan total terbaru ke memori browser
                localStorage.setItem('dz_admin_notif_count', totalBaru);

                // 2. LOGIKA UPDATE BADGE MERAH DI DASHBOARD (index.php)
                // Kode ini akan otomatis mengupdate badge jika admin sedang berada di index.php
                const containerAtas = document.getElementById('badge-container-atas');
                const angkaAtas = document.getElementById('badge-angka-atas');
                const boxKeterangan = document.getElementById('keterangan-notif-box');

                if (totalBaru > 0) {
                    if (angkaAtas) angkaAtas.innerText = totalBaru;
                    if (containerAtas) {
                        containerAtas.classList.remove('hidden');
                        containerAtas.classList.add('flex');
                    }
                    if (boxKeterangan) {
                        boxKeterangan.innerHTML = `
                            <p class="text-xs text-rose-400 font-semibold mt-1 animate-pulse">
                                ⚠️ ${data.pending} Baru &bull; ${data.verifikasi} Bukti Bayar
                            </p>
                        `;
                    }
                } else {
                    if (containerAtas) {
                        containerAtas.classList.remove('flex');
                        containerAtas.classList.add('hidden');
                    }
                    if (boxKeterangan) {
                        boxKeterangan.innerHTML = '<p class="text-xs text-slate-400 mt-1">Cek antrean & approval data</p>';
                    }
                }
            })
            .catch(err => console.log('Error Polling Notif:', err));
        }

        // Jalankan pengecekan setiap 3 detik di semua halaman admin
        setInterval(cekNotifGlobalAdmin, 3000);
        // Panggil sekali saat halaman baru di-load
        document.addEventListener('DOMContentLoaded', cekNotifGlobalAdmin);
    </script>
</head>
<body>