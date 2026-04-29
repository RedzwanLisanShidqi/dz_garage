<?php
// 1. Mulai session
session_start();

// 2. Hapus semua variabel session
$_SESSION = [];

// 3. Hancurkan session
session_destroy();

// 4. Bersihkan cookie session jika ada (opsional tapi bagus untuk keamanan)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 5. Tendang balik ke halaman login
header("location: login.php");
exit;
?>