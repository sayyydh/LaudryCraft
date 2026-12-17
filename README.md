# LaundryCrafty

LaundryCrafty adalah aplikasi web berbahasa Indonesia untuk membantu pencatatan operasional laundry. Dashboard menampilkan ringkasan pendapatan dan pesanan, sementara halaman lain menyediakan daftar pelanggan, layanan, transaksi, dan laporan pendapatan.

## Identitas

- **Nama:** Sayyidah Fatimah A. R.
- **NRP:** 5025251223
- **Kelas:** Pweb B

## Fitur

- **Dashboard:** ringkasan pendapatan hari ini, transaksi aktif, cucian selesai, jumlah pelanggan, grafik pendapatan, status cucian, dan transaksi terbaru.
- **Pelanggan:** melihat, mencari, dan menambahkan data pelanggan.
- **Layanan:** melihat jenis layanan laundry, harga per kilogram, dan deskripsinya.
- **Transaksi:** melihat dan mencari pesanan, membuat transaksi baru, serta menghitung estimasi harga dari berat dan layanan yang dipilih.
- **Laporan:** melihat ringkasan dan grafik pendapatan periode serta mencetak laporan melalui browser.
- **Halaman masuk:** form masuk staf yang mengarahkan ke dashboard jika username dan password diisi.

> Aplikasi ini belum menyediakan pendaftaran akun atau validasi kredensial. Saat koneksi database tidak tersedia, halaman operasional menampilkan data demonstrasi bawaan.

## Teknologi

- PHP 8
- MySQL atau MariaDB dengan PDO MySQL
- HTML, CSS, dan JavaScript
- Apache (misalnya melalui XAMPP)

## Menjalankan aplikasi

1. Tempatkan folder proyek di direktori web XAMPP, misalnya `C:\xampp2\htdocs\Pweb11`.
2. Jalankan Apache dan MySQL.
3. Buat database `laundrycraft2`, lalu impor [`database.sql`](database.sql) melalui phpMyAdmin.
4. Sesuaikan host, nama database, username, dan password pada [`config/database.php`](config/database.php) bila diperlukan.
5. Buka `http://localhost/Pweb11/login.php`. Isi username dan password untuk menuju dashboard.

## Tampilan

Screenshot di bawah diambil dari halaman aplikasi yang dirender secara lokal menggunakan data demonstrasi.

### Dashboard

![Dashboard LaundryCrafty](screenshots/dashboard.png)

### Halaman masuk

![Halaman masuk LaundryCrafty](screenshots/login.png)

Halaman pendaftaran belum tersedia di aplikasi, sehingga tidak ada screenshot pendaftaran.
