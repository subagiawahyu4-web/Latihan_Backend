# Praktikum Session dan Cookies
**Nama:** I Gusti Ngurah Agung Wahyu Subagia  
**NIM:** 250030612  
**Kelas:** BA253

## Isi proyek
File dibuat dalam satu folder utama agar tampil sederhana seperti contoh:
- `Auth.php`, `login.php`, `proses_login.php`, `logout.php` — autentikasi dan session.
- `counter.php`, `timeout.php`, `halaman_lain.php` — latihan session.
- `tema.php`, `sapaan.php`, `consent.php` — latihan cookie.
- `login_count.php` — penghitung kunjungan/login berbasis cookie.
- `koneksi.php`, `buat_user.php`, `dashboard.php` — koneksi dan halaman pengguna.
- `cart.php` — contoh keranjang belanja berbasis session.
- `produk_index.php`, `produk_tambah.php`, `produk_edit.php`, `produk_hapus.php` — contoh CRUD produk.
- `db_tugas2_pbo.sql` — struktur database contoh.

## Menjalankan
1. Ekstrak ZIP ke folder `htdocs/Session_Cookies_BA253`.
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Buka phpMyAdmin, import `db_tugas2_pbo.sql`.
4. Periksa pengaturan database pada `koneksi.php` (default XAMPP: user `root`, password kosong).
5. Buka `http://localhost/Session_Cookies_BA253/login.php`.

## Akun demo
- Username: `admin`
- Password: `Admin123!`

## Catatan
Ini proyek latihan lokal. Password pada tabel disimpan menggunakan hash. Untuk server produksi gunakan HTTPS, ubah cookie `secure` menjadi aktif, tambahkan CSRF protection, dan konfigurasi kredensial database secara aman.
