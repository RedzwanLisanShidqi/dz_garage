<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pelanggan - DZ GARAGE</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .register-box { width: 100%; max-width: 450px; }
    </style>
</head>
<body>
    <div class="register-box card">
        <h2 style="text-align: center;">Daftar Akun <span style="color: var(--primary);">User</span></h2>
        <p style="text-align: center; color: #777;">Lengkapi data diri untuk booking service</p>
        <hr style="margin: 15px 0; opacity: 0.2;">
        
        <form action="proses-register.php" method="POST">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Contoh: Budi Santoso" required>
            
            <label>Email (Gmail)</label>
            <input type="email" name="email" placeholder="budi@gmail.com" required>
            
            <label>Nomor WhatsApp</label>
            <input type="text" name="no_wa" placeholder="0812xxxx" required>
            
            <label>Password</label>
            <input type="password" name="password" placeholder="******" required>
            
            <button type="submit" name="daftar" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Daftar Sekarang</button>
        </form>
        
        <p style="text-align: center; margin-top: 15px; font-size: 14px;">
            Sudah punya akun? <a href="login.php" style="color: var(--primary); text-decoration: none;">Login di sini</a>
        </p>
    </div>
</body>
</html>