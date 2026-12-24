# 🔧 DZ Garage — Sistem Informasi Manajemen & Booking Bengkel

![PHP](https://img.shields.io/badge/PHP-7.4%2B%20%7C%208.x-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/Status-Active-success?style=flat-square)

**DZ Garage** adalah aplikasi berbasis web yang dibangun menggunakan **PHP Native** dan **MySQL/MariaDB** untuk mendigitalisasi operasional bengkel. Aplikasi ini mencakup sistem pemesanan (*booking*) jasa servis secara online, pelacakan status pengerjaan, manajemen stok suku cadang, verifikasi pembayaran dengan unggah bukti transfer, fitur notifikasi *real-time* (AJAX/polling), asisten **Chatbot** untuk pelanggan, hingga ekspor laporan ke Excel.

---

## 📑 Daftar Isi
- [Fitur Lengkap](#-fitur-lengkap)
- [Alur Sistem (Workflow)](#-alur-sistem-workflow)
- [Struktur Direktori & Penjelasan File](#-struktur-direktori--penjelasan-file)
- [Kebutuhan Sistem](#-kebutuhan-sistem)
- [Panduan Instalasi & Konfigurasi](#-panduan-instalasi--konfigurasi)
- [Menjalankan Aplikasi](#-menjalankan-aplikasi)
- [Tips Keamanan & Pemeliharaan](#-tips-keamanan--pemeliharaan)
- [Troubleshooting](#-troubleshooting)

---

## 🚀 Fitur Lengkap

### 1. Halaman Publik & Autentikasi
* **Landing Page (`halaman-utama.php`)**: Halaman utama informasi layanan dan profil bengkel DZ Garage.
* **Registrasi Pelanggan (`register.php` & `proses-register.php`)**: Pendaftaran akun pengguna baru.
* **Login Multi-Role (`login.php` & `proses-login.php`)**: Sistem autentikasi yang memisahkan hak akses **Admin** dan **User (Pelanggan)**.
* **Logout (`logout.php`)**: Menghapus sesi (*session*) pengguna dengan aman.

### 2. Panel Pengguna (Customer)
* **Dashboard User (`user/index.php`)**: Ringkasan aktivitas, menu navigasi (`user/navbar-user.php`), dan akses cepat layanan.
* **Asisten Chatbot (`user/proses-chatbot.php`)**: Fitur tanya jawab otomatis untuk membantu pelanggan mendapatkan informasi seputar bengkel/servis.
* **Booking Servis (`user/booking.php`, `user/tambah_booking.php`, `user/proses-booking.php`)**: Form pemesanan jadwal servis dan pemilihan jasa.
* **Pelacakan Status Booking (`user/status-booking.php` & `user/detail-booking-user.php`)**: Memantau progres booking (menunggu ACC, disetujui, menunggu pembayaran, lunas, atau ditolak).
* **Pembayaran & Unggah Bukti (`user/pembayaran.php` & `user/proses-pembayaran.php`)**: Mengunggah bukti transfer yang akan disimpan ke direktori `assets/img/`.
* **Notifikasi & Manajemen Riwayat (`user/cek-notif-user.php`, `user/clear-notif.php`, `user/hapus-riwayat.php`)**: Pengecekan notifikasi status booking/pembayaran, membersihkan notifikasi, dan menghapus riwayat booking.

### 3. Panel Admin
* **Dashboard Admin (`admin/index.php`)**: Ringkasan statistik bengkel dilengkapi komponen `header.php`, `navbar.php`, dan `footer.php`.
* **Notifikasi Admin (`admin/cek-notif-admin.php`)**: Pengecekan booking baru atau bukti pembayaran masuk.
* **Manajemen Booking & Verifikasi (`admin/manajemen-booking.php`, `admin/detail-booking.php`)**:
  * Menyetujui/menolak permintaan booking (`acc-booking.php`, `proses-acc.php`, `tolak-booking.php`).
  * Memverifikasi/menolak bukti pembayaran (`acc-bayar.php`, `tolak-bayar.php`).
  * Konfirmasi pelunasan (`konfirmasi-lunas.php`).
  * Menghapus data booking sementara atau permanen (`hapus-booking.php`, `hapus-permanen.php`).
* **Manajemen Jasa Servis (`admin/jasa-servis.php`)**: Tambah (`tambah-jasa-servis.php`, `proses-jasa.php`), ubah (`edit-jasa.php`), dan hapus (`hapus-jasa.php`) daftar layanan servis.
* **Manajemen Stok Barang / Sparepart (`admin/stok-barang.php`)**: Tambah (`tambah-stok-barang.php`, `proses-stok.php`), ubah (`edit-stok.php`), dan hapus (`hapus-stok.php`) inventaris suku cadang.
* **Laporan & Export Excel (`admin/laporan.php` & `admin/export-excel.php`)**: Melihat rekap transaksi dan mengunduh laporan dalam format spreadsheet/Excel.

---

## 🔄 Alur Sistem (Workflow)

1. **Registrasi & Login**: Pelanggan membuat akun melalui `register.php` lalu login.
2. **Pemesanan (Booking)**: Pelanggan mengisi form booking servis pada `user/booking.php`.
3. **Konfirmasi Admin**: Admin menerima notifikasi dan meninjau booking di `admin/manajemen-booking.php` (ACC atau Tolak).
4. **Pembayaran**: Setelah di-ACC, pelanggan melakukan pembayaran dan mengunggah bukti transfer melalui `user/pembayaran.php`.
5. **Verifikasi Pembayaran**: Admin memeriksa bukti transfer dan melakukan `ACC Bayar`, `Tolak Bayar`, atau `Konfirmasi Lunas`.
6. **Pelaporan**: Transaksi yang selesai tercatat pada `admin/laporan.php` dan dapat diekspor melalui `admin/export-excel.php`.

---

## 📁 Struktur Direktori & Penjelasan File

```text
dz_garage/
├── admin/
│   ├── index.php                  # Dashboard utama admin
│   ├── header.php                 # Komponen header & CSS panel admin
│   ├── navbar.php                 # Komponen navigasi admin
│   ├── footer.php                 # Komponen footer & script admin
│   ├── cek-notif-admin.php        # Endpoint pengecekan notifikasi admin
│   ├── manajemen-booking.php      # Daftar & manajemen seluruh booking
│   ├── detail-booking.php         # Detail data booking pelanggan
│   ├── acc-booking.php            # Aksi menyetujui booking
│   ├── proses-acc.php             # Proses persetujuan booking
│   ├── tolak-booking.php          # Aksi menolak booking
│   ├── acc-bayar.php              # Aksi menyetujui bukti pembayaran
│   ├── tolak-bayar.php            # Aksi menolak bukti pembayaran
│   ├── konfirmasi-lunas.php       # Aksi konfirmasi pelunasan transaksi
│   ├── hapus-booking.php          # Hapus data booking
│   ├── hapus-permanen.php         # Hapus permanen data booking
│   ├── jasa-servis.php            # Daftar jasa servis
│   ├── tambah-jasa-servis.php     # Form tambah jasa servis
│   ├── proses-jasa.php            # Proses simpan jasa servis
│   ├── edit-jasa.php              # Form & proses edit jasa servis
│   ├── hapus-jasa.php             # Hapus jasa servis
│   ├── stok-barang.php            # Daftar stok barang / sparepart
│   ├── tambah-stok-barang.php     # Form tambah stok barang
│   ├── proses-stok.php            # Proses simpan stok barang
│   ├── edit-stok.php              # Form & proses edit stok barang
│   ├── hapus-stok.php             # Hapus stok barang
│   ├── laporan.php                # Halaman rekapitulasi laporan
│   └── export-excel.php           # Script export laporan ke Excel
├── assets/
│   ├── css/
│   │   └── style.css              # Stylesheet utama aplikasi
│   └── img/
│       ├── logo.png               # Logo resmi DZ Garage
│       └── BUKTI-*.jpg / .png     # Direktori penyimpanan bukti pembayaran
├── config/
│   └── koneksi.php                # Konfigurasi koneksi database MySQL
├── user/
│   ├── index.php                  # Dashboard utama pelanggan
│   ├── navbar-user.php            # Komponen navigasi pelanggan
│   ├── booking.php                # Halaman daftar/form booking servis
│   ├── tambah_booking.php         # Form tambah booking baru
│   ├── proses-booking.php         # Proses penyimpanan data booking
│   ├── status-booking.php         # Halaman pantau status booking
│   ├── detail-booking-user.php    # Detail booking milik pelanggan
│   ├── pembayaran.php             # Halaman unggah bukti pembayaran
│   ├── proses-pembayaran.php      # Proses upload & simpan bukti bayar
│   ├── cek-notif-user.php         # Endpoint pengecekan notifikasi user
│   ├── clear-notif.php            # Hapus / bersihkan notifikasi user
│   ├── hapus-riwayat.php          # Hapus riwayat booking user
│   └── proses-chatbot.php         # Logika respons asisten chatbot
├── db_bengkel_dz.sql              # File dump skema & data database MySQL
├── halaman-utama.php              # Landing page publik
├── login.php                      # Halaman login
├── register.php                   # Halaman registrasi
├── logout.php                     # Script logout & destroy session
├── proses-login.php               # Handler autentikasi login
└── proses-register.php            # Handler pendaftaran akun baru