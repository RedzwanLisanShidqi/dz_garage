<?php
session_start();
include '../config/koneksi.php';

// Proteksi halaman agar hanya pelanggan yang bisa masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] != "pelanggan") { 
    header("location:../login.php"); 
    exit;
}

$jasa = mysqli_query($conn, "SELECT * FROM jasa_servis");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - DZ GARAGE</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        #chat-container {
            z-index: 1000;
            display: none;
            flex-direction: column;
        }
        #chat-box::-webkit-scrollbar {
            width: 4px;
        }
        #chat-box::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 10px;
        }
        .user-msg {
            align-self: flex-end;
            background: #f1c40f;
            color: #1a1a1a;
            padding: 8px 12px;
            border-radius: 15px 15px 0 15px;
            max-width: 85%;
            font-size: 13px;
            font-weight: 500;
        }
        .bot-msg {
            align-self: flex-start;
            background: #334155;
            color: #f8fafc;
            padding: 8px 12px;
            border-radius: 15px 15px 15px 0;
            max-width: 85%;
            font-size: 13px;
        }
        
        /* Custom scrollbar tipis khusus untuk box deskripsi yang panjang */
        .custom-scroll::-webkit-scrollbar {
            width: 3px;
        }
        .custom-scroll::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 4px;
        }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen">

    <nav class="flex flex-col sm:flex-row justify-between items-center p-4 bg-[#1a1a1a] text-white gap-3 sm:gap-0" style="border-bottom: 3px solid #f1c40f;">
        <h2 class="text-xl font-bold tracking-wide text-center sm:text-left">
            DZ <span style="color: var(--primary, #3498db);">GARAGE</span> <span class="text-[#f1c40f] text-sm sm:text-base block sm:inline-block">USER</span>
        </h2>
        <div class="flex flex-wrap items-center gap-2 sm:gap-3 justify-center">
            <span class="text-sm">Halo, <strong class="text-[#f1c40f]"><?= $_SESSION['nama']; ?></strong></span>
            <a href="status-booking.php" class="bg-[#334155] hover:bg-[#475569] text-white px-3 py-1.5 rounded text-xs sm:text-sm font-semibold transition duration-200">
                Status Booking
            </a>
            <a href="../logout.php" class="bg-[#e74c3c] hover:bg-[#c0392b] text-white px-3 py-1.5 rounded text-xs sm:text-sm font-semibold transition duration-200">
                Logout
            </a>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-6 sm:py-10">
        
        <div class="bg-[#1e293b] p-6 rounded-xl shadow-lg border-l-4 border-[#f1c40f] mb-8">
            <h3 class="text-xl sm:text-2xl font-bold text-[#f1c40f]">Pilih Paket Servis</h3>
            <p class="text-slate-400 text-sm sm:text-base mt-1">Silakan pilih layanan terbaik untuk motor Anda.</p>
        </div>

        <div id="jaring-jasa" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php while($row = mysqli_fetch_assoc($jasa)) : ?>
                <div class="card-jasa bg-[#1e293b] p-5 rounded-xl shadow-md border-t-4 border-[#3498db] flex flex-col justify-between hover:translate-y-[-4px] transition-all duration-300 h-[320px]">
                    
                    <div class="overflow-y-auto flex-1 pr-1 custom-scroll mb-4">
                        <h4 class="text-lg font-bold text-slate-100 tracking-wide mb-2 sticky top-0 bg-[#1e293b] pb-1"><?= $row['nama_jasa']; ?></h4>
                        
                        <p class="text-sm text-slate-400 leading-relaxed">
                            <?= nl2br($row['keterangan_paket']); ?>
                        </p>
                    </div>
                    
                    <div class="flex justify-between items-center pt-4 border-t border-slate-700/50 mt-auto bg-[#1e293b]">
                        <span class="font-extrabold text-[#f1c40f] text-base sm:text-lg">
                            Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                        </span>
                        <a href="booking.php?id=<?= $row['id_jasa']; ?>" class="bg-[#3498db] hover:bg-[#2980b9] text-white text-sm px-4 py-2 rounded-lg font-bold transition duration-200 shadow-md">
                            Booking
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div id="chat-container" class="fixed bottom-24 right-4 left-4 sm:left-auto sm:w-[360px] h-[450px] bg-[#1e293b] rounded-2xl shadow-2xl border border-slate-700 overflow-hidden">
        <div class="bg-[#1a1a1a] text-[#f1c40f] p-4 font-bold flex justify-between items-center border-b border-slate-700">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-sm">DZ-Bot (AI Assistant)</span>
            </div>
            <button onclick="toggleChat()" class="text-slate-400 hover:text-white text-2xl font-light">&times;</button>
        </div>
        
        <div id="chat-box" class="flex-1 overflow-y-auto p-4 flex flex-col gap-3 bg-[#0f172a]">
            <div class="bot-msg">Halo Brader! Gue DZ-Bot. Ada yang bisa gue bantu soal motor lo hari ini?</div>
        </div>
        
        <div class="p-3 bg-[#1e293b] border-t border-slate-700 flex gap-2">
            <input type="text" id="user-input" placeholder="Tanya soal servis motor..." class="flex-1 bg-[#0f172a] text-white text-sm border border-slate-700 focus:border-[#f1c40f] outline-none p-2.5 rounded-lg">
            <button onclick="kirimPesan()" class="bg-[#f1c40f] hover:bg-[#d4af37] text-[#1a1a1a] text-sm px-4 rounded-lg font-bold transition duration-200">Kirim</button>
        </div>
    </div>

    <button onclick="toggleChat()" class="fixed bottom-6 right-6 bg-[#f1c40f] text-[#1a1a1a] hover:scale-110 active:scale-95 rounded-full w-14 h-14 border-none cursor-pointer text-2xl shadow-xl flex items-center justify-center transition-all duration-200 z-[1001]">💬</button>

    <script>
        function toggleChat() {
            const chat = document.getElementById('chat-container');
            if (chat.style.display === 'none' || chat.style.display === '') {
                chat.style.display = 'flex';
            } else {
                chat.style.display = 'none';
            }
        }

        async function kirimPesan() {
            const input = document.getElementById('user-input');
            const chatBox = document.getElementById('chat-box');
            const pesan = input.value.trim();

            if (pesan === "") return;

            chatBox.innerHTML += `<div class="user-msg">${pesan}</div>`;
            input.value = "";
            chatBox.scrollTop = chatBox.scrollHeight;

            const loadingId = "loading-" + Date.now();
            chatBox.innerHTML += `<div id="${loadingId}" class="text-slate-500 text-xs pl-1 self-start animate-pulse">DZ-Bot lagi mikir...</div>`;

            try {
                const response = await fetch('proses-chatbot.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ pesan: pesan })
                });
                const data = await response.json();
                
                document.getElementById(loadingId).remove();
                chatBox.innerHTML += `<div class="bot-msg">${data.jawaban}</div>`;
            } catch (error) {
                document.getElementById(loadingId).innerText = "Koneksi bermasalah, Bro!";
            }
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        document.getElementById('user-input').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') kirimPesan();
        });

        // =========================================================================
        // SINKRONISASI KATALOG JASA REAL-TIME (AUTO-REFRESH GRID JASA)
        // =========================================================================
        // Memeriksa pembaruan data paket servis setiap 6 detik sekali
        setInterval(() => {
            const totalJasaAwal = document.querySelectorAll('.card-jasa').length;

            fetch('index.php')
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const totalJasaBaru = doc.querySelectorAll('.card-jasa').length;
                    
                    // Jika jumlah paket bertambah atau berkurang, langsung perbarui list katalog
                    if (totalJasaAwal !== totalJasaBaru) {
                        document.getElementById('jaring-jasa').innerHTML = doc.getElementById('jaring-jasa').innerHTML;
                    }
                })
                .catch(err => console.log('Gagal sinkronisasi katalog jasa:', err));
        }, 6000);
    </script>
</body>
</html>