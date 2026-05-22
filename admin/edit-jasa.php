<?php
session_start();
include '../config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php"); exit;
}

// Ambil data lama
$id = $_GET['id'];
$get = mysqli_query($conn, "SELECT * FROM jasa_servis WHERE id_jasa = '$id'");
$data = mysqli_fetch_assoc($get);

// Proses Update
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_jasa']);
    $ket  = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $hrg  = $_POST['harga'];

    $sql = "UPDATE jasa_servis SET nama_jasa='$nama', keterangan_paket='$ket', harga='$hrg' WHERE id_jasa='$id'";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Jasa berhasil diupdate!'); window.location='jasa-servis.php';</script>";
    }
}

include 'header.php';
include 'navbar.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 min-h-screen">

<div class="max-w-2xl mx-auto px-4 py-6 sm:py-12">
    
    <div class="mb-6">
        <a href="jasa-servis.php" class="text-slate-400 hover:text-[#f1c40f] text-sm font-semibold transition duration-200 no-underline inline-flex items-center gap-1">
            &larr; Kembali ke Manajemen Jasa
        </a>
        <h3 class="text-xl sm:text-2xl font-bold text-[#f1c40f] mt-3">Edit Paket Jasa</h3>
        <p class="text-slate-400 text-xs sm:text-sm mt-1">Perbarui informasi nama paket, rincian layanan, atau harga modal jasa servis.</p>
    </div>

    <div class="bg-[#1e293b] p-6 rounded-xl shadow-xl border-t-4 border-[#3498db]">
        <form action="" method="POST" class="space-y-5">
            
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1.5">Nama Paket :</label>
                <input type="text" name="nama_jasa" value="<?= $data['nama_jasa']; ?>" required 
                       class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] focus:ring-1 focus:ring-[#f1c40f] outline-none p-3 rounded-lg text-sm transition duration-200"
                       placeholder="Contoh: Servis Ringan Vario">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1.5">Keterangan Paket :</label>
                <textarea name="keterangan" rows="5" required 
                          class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] focus:ring-1 focus:ring-[#f1c40f] outline-none p-3 rounded-lg text-sm transition duration-200 font-mono text-xs leading-relaxed"
                          placeholder="Masukkan rincian servis..."><?= $data['keterangan_paket']; ?></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1.5">Harga Paket (Rp) :</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500 text-sm font-bold">Rp</span>
                    <input type="number" name="harga" value="<?= $data['harga']; ?>" required 
                           class="w-full bg-[#0f172a] text-white border border-slate-700 focus:border-[#f1c40f] focus:ring-1 focus:ring-[#f1c40f] outline-none py-3 pl-10 pr-3 rounded-lg text-sm font-bold text-[#f1c40f] transition duration-200"
                           placeholder="Masukkan nominal harga">
                </div>
            </div>
            
            <div class="pt-2">
                <button type="submit" name="update" 
                        class="w-full bg-[#3498db] hover:bg-[#2980b9] text-white font-extrabold rounded-lg text-sm p-3.5 transition duration-200 shadow-md tracking-wider uppercase">
                    Simpan Perubahan
                </button>
            </div>
            
        </form>
    </div>
</div>

</body>
</html>
<?php include 'footer.php'; ?>