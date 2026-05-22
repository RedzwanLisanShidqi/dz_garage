<?php
session_start();
include '../config/koneksi.php';

if (isset($_SESSION['id_user'])) {
    $id_user = $_SESSION['id_user'];
    // Matikan notif agar pop-up tidak muncul berulang kali
    mysqli_query($conn, "UPDATE booking SET notif_user = 1 WHERE id_user = '$id_user' AND notif_user = 0");
}
?>