<?php
ob_clean();
session_start();
include '../config/koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] != "pelanggan") {
    echo json_encode(['total' => 0, 'data' => []]);
    exit;
}

$id_user = $_SESSION['id_user'];
$query = mysqli_query($conn, "SELECT id_booking, status, alasan_tolak FROM booking WHERE id_user = '$id_user' AND notif_user = 0");

$hasil = [];
while ($row = mysqli_fetch_assoc($query)) {
    $hasil[] = [
        'id_booking' => $row['id_booking'],
        'status' => $row['status'],
        'alasan' => $row['alasan_tolak'] ? $row['alasan_tolak'] : 'Tidak ada keterangan tambahan.'
    ];
}

echo json_encode([
    'total' => count($hasil),
    'data'  => $hasil
]);
exit;
?>