# stora — Retail POS & Inventory Management

STORA adalah aplikasi berbasis web untuk mengelola operasional toko retail, meliputi produk, persediaan, transaksi penjualan, dan laporan.

## 1. Teknologi

- PHP 8+
- MySQL / MariaDB
- HTML5
- CSS3
- Vanilla JavaScript
- PDO untuk koneksi database

## 2. Persyaratan

- Windows
- XAMPP
- PHP 8 atau lebih baru
- MySQL / MariaDB
- Browser modern

Pastikan ekstensi PHP berikut aktif:
- pdo_mysql
- fileinfo
- mbstring

## 3. Instalasi

1. Taruh folder repositori di `C:\xampp\htdocs\stora\`. File `index.php` dan `api.php` berada langsung di root repositori.
2. Buka XAMPP Control Panel.
3. Jalankan Apache dan MySQL.
4. Buka `http://localhost/phpmyadmin`.
5. Untuk instalasi baru, impor `database.sql` di phpMyAdmin. File ini sudah membuat database `stora_pos` dan mengisi data awal. Untuk instalasi yang sudah punya data, gunakan database existing.
6. Sesuaikan koneksi di `config.php` jika diperlukan.
7. Buka `http://localhost/stora/`. Jika nama folder repositori masih `storan`, buka `http://localhost/storan/` hingga folder diganti nama.

Browser memuat ES Modules langsung dari Apache. Node.js hanya dipakai untuk pemeriksaan sintaks saat pengembangan.

## 4. Konfigurasi Database

Nama database aplikasi adalah `stora_pos`. Gunakan pengaturan koneksi dari instalasi MySQL/MariaDB lokalmu di `config.php`.

## 5. Fitur Aplikasi

- Dashboard penjualan dan inventori
- Manajemen produk
- Manajemen kategori
- Pencarian produk
- Upload gambar produk
- Manajemen persediaan
- Pencatatan barang masuk dan keluar
- Kasir / Point of Sale
- Checkout dan metode pembayaran
- Riwayat transaksi
- Pergerakan stok
- Laporan penjualan

## 6. Struktur Folder

```text
stora/
├── .gitignore
├── assets/
│   ├── css/          # main.css dan stylesheet modular
│   ├── js/           # app.js, core, komponen, dan modul halaman
│   ├── images/
│   └── products/
├── backend/          # Controller, repository, dan helper API
├── components/       # Head, navigasi, modal, popup, dan toast
├── pages/            # Tujuh halaman aplikasi
├── docs/
├── api.php
├── config.php
├── database.sql
├── index.php
└── README.md
```

- [Arsitektur dan alur aplikasi](docs/architecture.md)
- [Kontrak API](docs/api.md)
- [Pemetaan refactoring dan hasil pengujian](docs/refactoring.md)

## 7. Catatan

- Data produk dan harga awal merupakan data simulasi.
- Database harus diimpor sebelum aplikasi dijalankan.
- Pastikan folder `assets/products/` dapat ditulisi oleh PHP agar upload gambar berfungsi.
- Proyek ini ditujukan untuk pembelajaran dan pengembangan. Sebelum digunakan dalam operasional bisnis sungguhan, diperlukan penguatan autentikasi, otorisasi, keamanan, dan backup database.
