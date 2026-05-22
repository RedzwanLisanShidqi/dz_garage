<?php
ob_clean();
session_start();
include '../config/koneksi.php';

header('Content-Type: application/json');

// Pastikan yang akses beneran admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    echo json_encode(['pending' => 0, 'verifikasi' => 0, 'total' => 0]);
    exit;
}

// Menghitung jumlah booking baru masuk yang berstatus pending dan notif_admin = 1 (Belum dibaca)
$q_pending = mysqli_query($conn, "SELECT COUNT(*) as total FROM booking WHERE status = 'pending' AND notif_admin = 1");
$d_pending = mysqli_fetch_assoc($q_pending);
$pending = (int)$d_pending['total'];

// Menghitung jumlah transferan baru masuk yang berstatus menunggu_verifikasi dan notif_admin = 1 (Belum dibaca)
$q_verif = mysqli_query($conn, "SELECT COUNT(*) as total FROM booking WHERE status = 'menunggu_verifikasi' AND notif_admin = 1");
$d_verif = mysqli_fetch_assoc($q_verif);
$verif = (int)$d_verif['total'];

// Total keseluruhan notif
$total = $pending + $verif;

echo json_encode([
    'pending' => $pending,
    'verifikasi' => $verif,
    'total' => $total
]);
exit;