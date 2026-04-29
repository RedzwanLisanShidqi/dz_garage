<!DOCTYPE html>
<html>
<head>
    <title>Login - DZ GARAGE</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Agar form login berada tepat di tengah layar */
        body { 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            background: #f0f2f5; /* Warna background sedikit lebih soft */
        }
        .login-box { 
            width: 100%; 
            max-width: 400px; 
            text-align: center; 
            border-top: 5px solid var(--primary); /* Aksen warna bengkel di atas card */
        }
        .logo-bengkel {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="login-box card">
        <div class="logo-bengkel">
            DZ <span style="color: var(--primary);">GARAGE</span>
        </div>
        <p style="color: #666; margin-bottom: 25px; font-size: 14px;">Manajemen Sistem Informasi Booking Service</p>
        
        <form action="proses-login.php" method="POST">
            <div style="text-align: left;">
                <label style="font-size: 13px; font-weight: 600;">Alamat Email</label>
                <input type="email" name="email" placeholder="contoh@mail.com" required>
            </div>
            
            <div style="text-align: left; margin-top: 10px;">
                <label style="font-size: 13px; font-weight: 600;">Password</label>
                <input type="password" name="password" placeholder="******" required>
            </div>

            <button type="submit" name="login" class="btn btn-primary" style="width: 100%; margin-top: 20px; padding: 15px;">
                Masuk ke Sistem
            </button>
        </form>

        <hr style="margin: 25px 0; opacity: 0.1;">

        <p style="font-size: 14px; color: #555;">
            Belum punya akun pelanggan? <br>
            <a href="register.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">Daftar Sekarang</a>
        </p>
    </div>
</body>
</html>