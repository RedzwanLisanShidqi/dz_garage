<?php
session_start();
include '../config/koneksi.php';

// Cek akses admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    exit("Akses ditolak.");
}

if (isset($_GET['bulan'])) {
    $bulan = $_GET['bulan']; // Format: YYYY-MM
    $nama_bulan = $_GET['nama'];

    // Header untuk memaksa download file excel
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_DZ_Garage_$nama_bulan.xls");

    // Query data lunas pada bulan tersebut
    $sql = "SELECT booking.*, jasa_servis.nama_jasa, users.nama 
            FROM booking 
            JOIN jasa_servis ON booking.id_jasa = jasa_servis.id_jasa 
            JOIN users ON booking.id_user = users.id_user 
            WHERE booking.status = 'lunas' 
            AND booking.tgl_booking LIKE '$bulan%'
            ORDER BY tgl_booking ASC";
    
    $query = mysqli_query($conn, $sql);
?>

    <center>
        <h2>LAPORAN PENJUALAN DZ GARAGE</h2>
        <h3>Periode: <?= $nama_bulan; ?></h3>
    </center>

    <table border="1">
        <thead>
            <tr style="background-color: #f1c40f;">
                <th>No. Antrean</th>
                <th>Tanggal</th>
                <th>Nama Pelanggan</th>
                <th>Motor</th>
                <th>Layanan Jasa</th>
                <th>Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_omset = 0;
            while($data = mysqli_fetch_assoc($query)) : 
                $total_omset += $data['total_bayar'];
            ?>
            <tr>
                <td><?= $data['no_antrean']; ?></td>
                <td><?= $data['tgl_booking']; ?></td>
                <td><?= $data['nama']; ?></td>
                <td><?= $data['nama_motor']; ?></td>
                <td><?= $data['nama_jasa']; ?></td>
                <td><?= $data['total_bayar']; ?></td>
            </tr>
            <?php endwhile; ?>
            <tr style="font-weight: bold; background-color: #eee;">
                <td colspan="5" align="right">TOTAL PENDAPATAN : </td>
                <td><?= $total_omset; ?></td>
            </tr>
        </tbody>
    </table>

<?php 
} else {
    echo "Pilih bulan terlebih dahulu.";
}
?>