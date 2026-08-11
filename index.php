<?php
// Deployment entrypoint for DZ GARAGE
// - Hides errors from display in production
// - Loads DB config if present
// - Redirects users by role or to the public landing page

ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);
date_default_timezone_set('Asia/Jakarta');

session_start();

$base = __DIR__;
$dbFile = $base . '/config/koneksi.php';
if (file_exists($dbFile)) {
	require_once $dbFile;
}

$role = $_SESSION['role'] ?? null;
if ($role === 'admin') {
	header('Location: admin/index.php');
	exit;
} elseif ($role === 'pelanggan') {
	header('Location: user/index.php');
	exit;
} else {
	header('Location: halaman-utama.php');
	exit;
}

?>

