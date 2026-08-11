<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DZ GARAGE</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Menggunakan CSS Variables kustom jika style.css tidak mendefinisikannya */
        :root {
            --primary: #f1c40f;      /* Kuning khas DZ Garage */
            --accent-blue: #3498db; /* Biru Accent */
        }

        /* TEMA GELAP: Menyesuaikan background body dengan dashboard */
        body { 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            background: #0f172a; /* Slate gelap premium */
            font-family: system-ui, -apple-system, sans-serif;
            margin: 0;
            padding: 0 15px;
        }

        /* BOX CARD: Diubah ke warna slate terang (#1e293b) */
        .login-box { 
            width: 100%; 
            max-width: 400px; 
            text-align: center; 
            background: #1e293b; /* Menyesuaikan box di dashboard */
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3), 0 8px 10px -6px rgba(0, 0, 0, 0.3);
            border-top: 5px solid var(--primary); /* Aksen garis kuning di atas card */
        }

        .logo-bengkel {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: 1px;
            color: #ffffff;
        }

        /* Styling Form Input agar masuk tema Dark Mode */
        .form-group {
            text-align: left; 
            margin-top: 15px;
        }

        .form-group label {
            font-size: 13px; 
            font-weight: 600; 
            color: #94a3b8; /* Teks abu-abu terang */
            display: block;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            background: #0f172a; /* Inputan dibuat gelap mendalam */
            border: 1px solid #334155;
            border-radius: 8px;
            color: #f8fafc;
            font-size: 14px;
            box-sizing: border-box;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            border-color: var(--primary); /* Fokus input jadi warna kuning */
        }

        /* Tombol Masuk Bertema Kuning Gagah */
        .btn-login {
            width: 100%; 
            margin-top: 25px; 
            padding: 12px;
            background: var(--primary);
            color: #1a1a1a;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-login:hover {
            background: #d4af37;
            transform: translateY(-1px);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="logo-bengkel">
            DZ <span style="color: var(--accent-blue);">GARAGE</span>
        </div>
        <p style="color: #94a3b8; margin-bottom: 25px; font-size: 14px;">Manajemen Sistem Informasi Booking Service</p>
        
        <form action="proses-login.php" method="POST">
            <div class="form-group">
                <label>Alamat Email</label>
                <input type="email" name="email" placeholder="contoh@mail.com" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="******" required>
            </div>

            <button type="submit" name="login" class="btn-login">
                Masuk ke Sistem
            </button>
        </form>

        <hr style="margin: 25px 0; border: 0; border-top: 1px solid #334155; opacity: 0.5;">

        <p style="font-size: 14px; color: #94a3b8; line-height: 1.6;">
            Belum punya akun pelanggan? <br>
            <a href="register.php" style="color: var(--primary); text-decoration: none; font-weight: 600; transition: color 0.2s;" onmouseover="this.style.color='#d4af37'" onmouseout="this.style.color='var(--primary)'">Daftar Sekarang</a>
        </p>
         <a href="halaman-utama.php" style="color: var(--primary); text-decoration: none; font-weight: 600; transition: color 0.2s;" onmouseover="this.style.color='#d4af37'" onmouseout="this.style.color='var(--primary)'">  kembali ke halaman utama</a>
          
    </div>
</body>
</html>