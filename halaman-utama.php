<!DOCTYPE html>
<html lang="id" class="scroll-smooth"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DZ GARAGE - Trusted Pioneer Workshop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .bg-workshop {
            background: radial-gradient(circle at top, #1e293b 0%, #0f172a 100%);
        }
    </style>
</head>
<body class="bg-workshop text-slate-100 min-h-screen flex flex-col justify-between selection:bg-[#fbbf24] selection:text-slate-900">

    <nav class="border-b border-slate-800/60 bg-[#0f172a]/80 backdrop-blur-md sticky top-0 z-50 w-full">
        <div class="w-full px-4 sm:px-8 lg:px-12 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="assets/img/logo.png" alt="DZ GARAGE Logo" class="h-12 w-12 object-contain rounded-md border border-slate-700 shadow-md">
                <span class="text-xl font-extrabold tracking-wider text-white">DZ <span class="text-[#fbbf24]">GARAGE</span></span>
            </div>
            
            <div class="flex items-center gap-4">
                <a href="login.php" class="text-sm font-bold text-slate-300 hover:text-[#fbbf24] transition duration-200">
                    Masuk
                </a>
                <a href="register.php" class="bg-[#fbbf24] hover:bg-[#f59e0b] text-slate-900 px-5 py-2.5 rounded-xl text-sm font-bold transition duration-200 shadow-lg shadow-amber-500/10 transform hover:-translate-y-0.5">
                    Daftar Akun
                </a>
            </div>
        </div>
    </nav>

    <main class="w-full flex flex-col items-center justify-center px-4 sm:px-12 lg:px-20 py-12 sm:py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#1e293b_1px,transparent_1px),linear-gradient(to_bottom,#1e293b_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_50%,#000_70%,transparent_100%)] opacity-20"></div>

        <div class="w-full text-center relative z-10">
            <div class="inline-block p-4 bg-black/40 rounded-2xl border border-slate-800 backdrop-blur-sm shadow-2xl mb-8 transform hover:scale-105 transition duration-300">
                <img src="assets/img/logo.png" alt="DZ GARAGE Main Logo" class="h-32 w-32 sm:h-40 sm:w-40 object-contain mx-auto">
            </div>

            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold text-white tracking-tight leading-tight w-full">
                Males Antre di Bengkel?<br>
                <span class="bg-gradient-to-r from-[#fbbf24] via-amber-400 to-yellow-500 bg-clip-text text-transparent">Booking Service Aja!</span>
            </h1>
            
            <p class="mt-6 text-base sm:text-lg lg:text-xl text-slate-400 max-w-4xl mx-auto leading-relaxed">
                Rawat performa motor kesayangan lo tanpa perlu buang waktu menunggu lama. Pilih paket servis, atur jadwal booking servis, dan pantau status antrean lo secara <span class="text-slate-200 font-semibold">real-time</span>.
            </p>

            <div class="mt-10 flex flex-col sm:flex-row justify-center items-center gap-4 max-w-md mx-auto">
                <a href="https://www.google.com/maps?cid=11899658017277157441&g_mp=Cidnb29nbGUubWFwcy5wbGFjZXMudjEuUGxhY2VzLlNlYXJjaFRleHQ" target="_blank" class="w-full bg-[#fbbf24] hover:bg-[#f59e0b] text-slate-950 px-8 py-4 rounded-xl text-base font-extrabold tracking-wide hover:shadow-xl hover:shadow-amber-500/20 transform hover:-translate-y-1 transition duration-200 text-center">
                    Lokasi
                </a>
                <a href="#sosmed-bengkel" class="w-full bg-slate-800/80 hover:bg-slate-700 text-slate-200 px-8 py-4 rounded-xl text-base font-bold border border-slate-700/60 transition duration-200 text-center">
                    Tentang Kami
                </a>
            </div>
        </div>
    </main>

    <section id="tentang-bengkel" class="w-full bg-[#0b1222]/90 border-t border-slate-800/80 py-16 px-4 sm:px-12 lg:px-20">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-2xl sm:text-4xl font-extrabold text-white mb-6">
                Mengenal <span class="text-[#fbbf24]">DZ GARAGE</span>
            </h2>
            <div class="text-slate-400 text-sm sm:text-base leading-relaxed text-justify space-y-4 mb-10">
                <p>
                    Selamat datang di DZ GARAGE, solusi perawatan sepeda motor modern dan terpercaya yang berlokasi di Jl. Kelurahan Jatijajar No.1 No.82, RT.6/RW.2, Jatijajar, Kec. Tapos, Kota Depok, Jawa Barat. Kami hadir sebagai bengkel pelopor yang mengintegrasikan perawatan performa mesin mekanis konvensional dengan efisiensi sistem reservasi berbasis teknologi digital. Didukung oleh tim mekanik berpengalaman dan peralatan modern, kami berkomitmen memberikan pelayanan pemeliharaan kendaraan terbaik mulai dari servis berkala, pembersihan komponen CVT, sistem injeksi dan servis rutin lainnya.
                </p>
                <p>
                    Kami memahami bahwa waktu Anda sangat berharga. Oleh karena itu, platform Booking Service daring ini dirancang khusus untuk memangkas waktu tunggu antrean Anda di bengkel. Melalui sistem transparan kami, pelanggan dapat dengan mudah memilih jenis layanan, melakukan pembayaran deposit (*down payment*) yang aman, serta memantau nomor urut antrean secara langsung dari perangkat Anda kapan saja dan di mana saja. Rawat kendaraan Anda bersama kami demi kenyamanan dan keselamatan berkendara yang optimal.
                </p>
            </div>

            <div id="sosmed-bengkel" class="pt-8 border-t border-slate-800/60 max-w-md mx-auto">
                <p class="text-slate-400 text-xs font-mono uppercase tracking-widest mb-4">Hubungi Kami:</p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="https://wa.me/6287860384104?text=Halo%20Admin%20DZ%20GARAGE,%20saya%20mau%20tanya%20seputar%20servis" target="_blank" class="w-full bg-[#25D366] hover:bg-[#20ba5a] text-white px-6 py-3.5 rounded-xl text-sm font-bold tracking-wide flex items-center justify-center gap-2 shadow-lg shadow-green-500/10 transform hover:-translate-y-0.5 transition duration-200">
                        💬 WhatsApp Admin
                    </a>
                    
                    <a href="https://www.instagram.com/dzgarage.id?igsh=bGt2dDJpMnhneDN1" target="_blank" class="w-full bg-gradient-to-r from-[#833ab4] via-[#fd1d1d] to-[#fcb045] hover:opacity-90 text-white px-6 py-3.5 rounded-xl text-sm font-bold tracking-wide flex items-center justify-center gap-2 shadow-lg shadow-orange-500/10 transform hover:-translate-y-0.5 transition duration-200">
                        📸 Instagram Kami
                    </a>
                </div>
            </div>

        </div>
    </section>

    <footer class="border-t border-slate-800/60 bg-[#0b1222] py-6 w-full">
        <div class="w-full px-4 text-center text-xs text-slate-500 font-mono">
            © 2026 <span class="text-slate-400 font-bold">DZ GARAGE</span>. All Rights Reserved. Created by DZ GARAGE MANAGEMENT
        </div>
    </footer>

</body>
</html>