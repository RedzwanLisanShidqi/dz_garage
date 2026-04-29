<?php
session_start();
include '../config/koneksi.php';

// Proteksi halaman agar hanya pelanggan yang bisa masuk
if ($_SESSION['role'] != "pelanggan") { 
    header("location:../login.php"); 
    exit;
}

$jasa = mysqli_query($conn, "SELECT * FROM jasa_servis");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - DZ GARAGE</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* CSS Tambahan agar Chatbot tetap rapi mengikuti tema */
        #chat-container {
            z-index: 1000;
            display: none;
            flex-direction: column;
            border: 1px solid #ddd;
        }
        #chat-box::-webkit-scrollbar {
            width: 5px;
        }
        #chat-box::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }
        .user-msg {
            align-self: flex-end;
            background: var(--primary);
            color: white;
            padding: 8px 12px;
            border-radius: 15px 15px 0 15px;
            max-width: 80%;
            font-size: 13px;
        }
        .bot-msg {
            align-self: flex-start;
            background: #f1f1f1;
            color: #333;
            padding: 8px 12px;
            border-radius: 15px 15px 15px 0;
            max-width: 80%;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <nav>
        <h2>DZ <span style="color: var(--primary);">GARAGE</span></h2>
        <div>
            <span>Halo, <strong><?= $_SESSION['nama']; ?></strong></span>
            <a href="status-booking.php" class="btn" style="background: #34495e; color: white; margin-left: 10px;">
                Status Booking
            </a>
            <a href="../logout.php" class="btn btn-primary" style="margin-left:10px;">
                Logout
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h3>Pilih Paket Servis</h3>
            <p>Silakan pilih layanan terbaik untuk motor Anda.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
            <?php while($row = mysqli_fetch_assoc($jasa)) : ?>
                <div class="card" style="border-left: 5px solid var(--primary);">
                    <h4><?= $row['nama_jasa']; ?></h4>
                    <p style="font-size: 13px; color: #666; margin: 10px 0;">
                        <?= nl2br($row['keterangan_paket']); ?>
                    </p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px;">
                        <span style="font-weight: bold; color: var(--primary); font-size: 18px;">
                            Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                        </span>
                        <a href="booking.php?id=<?= $row['id_jasa']; ?>" class="btn btn-primary">
                            Booking
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div id="chat-container" style="position: fixed; bottom: 90px; right: 20px; width: 350px; height: 450px; background: white; border-radius: 15px; box-shadow: 0 5px 25px rgba(0,0,0,0.2); overflow: hidden;">
        <div style="background: #1a1a1a; color: #f1c40f; padding: 15px; font-weight: bold; display: flex; justify-content: space-between; align-items: center;">
            <span>DZ-Bot (AI Assistant)</span>
            <button onclick="toggleChat()" style="background: none; border: none; color: white; cursor: pointer; font-size: 20px;">&times;</button>
        </div>
        <div id="chat-box" style="flex: 1; overflow-y: auto; padding: 15px; display: flex; flex-direction: column; gap: 10px; background: #fff;">
            <div class="bot-msg">Halo Brader! Gue DZ-Bot. Ada yang bisa gue bantu soal motor lo hari ini?</div>
        </div>
        <div style="padding: 10px; border-top: 1px solid #eee; display: flex; gap: 5px;">
            <input type="text" id="user-input" placeholder="Tanya soal servis motor..." style="flex: 1; border: 1px solid #ddd; outline: none; padding: 8px; border-radius: 5px;">
            <button onclick="kirimPesan()" style="background: #f1c40f; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; font-weight: bold;">Kirim</button>
        </div>
    </div>

    <button onclick="toggleChat()" style="position: fixed; bottom: 20px; right: 20px; background: #1a1a1a; color: #f1c40f; border-radius: 50%; width: 60px; height: 60px; border: none; cursor: pointer; font-size: 24px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); z-index: 1001;">💬</button>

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

            // Tampilkan pesan user
            chatBox.innerHTML += `<div class="user-msg">${pesan}</div>`;
            input.value = "";
            chatBox.scrollTop = chatBox.scrollHeight;

            // Loading indikator
            const loadingId = "loading-" + Date.now();
            chatBox.innerHTML += `<div id="${loadingId}" style="align-self: flex-start; font-size: 11px; color: #999;">DZ-Bot lagi mikir...</div>`;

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

        // Support tekan Enter
        document.getElementById('user-input').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') kirimPesan();
        });
    </script>
</body>
</html>