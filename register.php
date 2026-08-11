<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelanggan - DZ GARAGE</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen flex items-center justify-center px-4 py-8">

    <div class="w-full max-w-md bg-[#1e293b] p-6 sm:p-8 rounded-2xl shadow-2xl border-t-4 border-[#3498db]">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-black tracking-wide text-white">
                Daftar Akun <span class="text-[#f1c40f]">User</span>
            </h2>
            <p class="text-slate-400 text-sm mt-1.5">Lengkapi data diri untuk booking service di DZ Garage</p>
        </div>
        
        <hr class="border-slate-700 my-4 opacity-50">
        
        <form action="proses-register.php" method="POST" autocomplete="off" class="space-y-4.5">
            <div>
                <label class="block text-xs sm:text-sm font-semibold text-slate-300 mb-1.5">Nama Lengkap :</label>
                <input type="text" name="nama" placeholder="Contoh: Budi Santoso" required 
                       class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] focus:ring-1 focus:ring-[#f1c40f] outline-none p-3 rounded-lg text-sm transition duration-200">
            </div>
            
            <div>
                <label class="block text-xs sm:text-sm font-semibold text-slate-300 mb-1.5">Email (Gmail) :</label>
                <input type="email" name="email" placeholder="budi@gmail.com" required autocomplete="none"
                       class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] focus:ring-1 focus:ring-[#f1c40f] outline-none p-3 rounded-lg text-sm transition duration-200">
            </div>
            
            <div>
                <label class="block text-xs sm:text-sm font-semibold text-slate-300 mb-1.5">Nomor WhatsApp :</label>
                <input type="text" name="no_wa" placeholder="Contoh: 0812xxxx" required 
                       class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] focus:ring-1 focus:ring-[#f1c40f] outline-none p-3 rounded-lg text-sm transition duration-200">
            </div>
            
            <div>
                <label class="block text-xs sm:text-sm font-semibold text-slate-300 mb-1.5">Password :</label>
                <input type="password" name="password" placeholder="******" required autocomplete="new-password"
                       class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] focus:ring-1 focus:ring-[#f1c40f] outline-none p-3 rounded-lg text-sm transition duration-200">
            </div>
            
            <div class="pt-3">
                <button type="submit" name="daftar" 
                        class="w-full bg-[#3498db] hover:bg-[#2980b9] text-white font-extrabold rounded-lg text-sm p-3.5 transition duration-200 shadow-md tracking-wider uppercase">
                    Daftar Sekarang
                </button>
            </div>
        </form>
        
        <p class="text-center mt-6 text-xs sm:text-sm text-slate-400">
            Sudah punya akun? 
            <a href="login.php" class="text-[#f1c40f] hover:text-[#d4af37] font-bold no-underline transition duration-200 ml-1">
                Login di sini
            </a>
        </p>
            <a href="halaman-utama.php" class="w-full text-center inline-block text-[#f1c40f] hover:text-[#d4af37] font-bold no-underline transition duration-200">
                kembali ke halaman utama
            </a>
    </div>

</body>
</html>