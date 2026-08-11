<?php
session_start();
header('Content-Type: application/json');

include '../config/koneksi.php'; 

$json = file_get_contents('php://input');
$data_input = json_decode($json, true);
$pesan_user = isset($data_input['pesan']) ? strtolower(trim($data_input['pesan'])) : '';

if (empty($pesan_user)) {
    echo json_encode(['jawaban' => 'Tanya apa brader?']);
    exit;
}

$kamus = [
    'halo' => 'Halo brader! Selamat datang di DZ Garage. Ada yang bisa gue bantu soal motor lo?',
    'hi' => 'Hi Masbro! Mau servis atau cuma mau tanya-tanya harga nih?',
    'alamat' => 'Bengkel kita lokasinya di Depok, brader. Langsung gas aja ke sini!',
    'lokasi' => 'Lokasi DZ GARAGE ada di Depok. Cek aja di Maps pasti ketemu!',
    'harga' => 'Untuk cek harga lengkap, lo bisa liat di kartu paket servis di home ini ya.',
    'booking' => 'Cara booking gampang: pilih paket servisnya, klik tombol Booking, terus isi jadwalnya. Beres!',
    'jam' => 'Kita buka dari jam 09.00 pagi sampe jam 17.00 sore, Senin - Sabtu.',
    'makasih' => 'Siap brader! Ditunggu kedatangannya di DZ Garage ya. Salam satu aspal!',
    'brebet' => 'di bawa aja dulu ke bengkel kami, nanti kami bantu untuk pengecekkan nya pilih opsi pada paket servis "booking saja" okeyy',
    'gredek' => 'itu di karena kan bagian CVT sudah terlalu kotor perlu di servis, gue saranin buat ambil paket servis CVT sesuai jenis motor lo',
    'kasar' => 'saya sarankan untuk mengambil paket full servis sesuai dengan jenis motor anda',
    'oli' => 'jangka waktu pergantian oli mesin minimal 2000km atau sebulan/1x',
    'estimasi' => 'full servis 1 jam, ganti oli saja 15 menit, servis CVT saja 15 menit (di luar waktu jika ada pergantian part)',
    'vespa' => 'mohon maaf kami belum menyediakan jasa servis untuk motor tersebut',
    'manual' => 'mohon maaf kami belum menyediakan jasa servis untuk jenis motor tersebut',
    'terima kasih' => 'sama sama, ada yang ingin di tanyakan lagi ?',
];

$jawaban_ai = "";

foreach ($kamus as $keyword => $response) {
    if (strpos($pesan_user, $keyword) !== false) {
        $jawaban_ai = $response;
        break; 
    }
}

if (empty($jawaban_ai)) {
    $jawaban_ai = "Aduh brader, gue kurang paham maksud lo. Coba tanya soal 'harga', 'lokasi', atau 'cara booking' ya!";
}

// Kirim balik ke UI
echo json_encode(['jawaban' => $jawaban_ai]);