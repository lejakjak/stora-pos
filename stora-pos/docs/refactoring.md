# Refactoring stora

Refactoring dimulai dari `main` pada commit `39de6e6` dan dikerjakan di `refactor/modular-structure`. Fokusnya memisahkan tanggung jawab empat file utama sambil menjaga tampilan, kontrak API, dan aturan bisnis.

## Pemetaan file

| File awal | Lokasi setelah refactoring | Baris awal → entry point baru |
| --- | --- | ---: |
| `index.php` | `index.php` merangkai tujuh file `pages/` dan delapan file `components/`. | 1.040 → 45 |
| `assets/style.css` | `assets/css/main.css` memuat 16 modul CSS sesuai urutan cascade lama. File lama dilepas. | 2.537 → 17 |
| `assets/app.js` | `assets/js/app.js` memuat modul `core/`, `components/`, dan `modules/`. File lama dilepas. | 1.596 → 69 |
| `api.php` | Router tetap di `api.php`. Pekerjaan endpoint berpindah ke lima controller, dua repository, dan tiga helper. | 250 → 82 |
| `config.php` | Lokasi dan isi sama. | 22 → 22 |
| `database.sql` | Lokasi dan isi sama. | 98 → 98 |

Angka di kolom kanan membandingkan entry point, sehingga pemindahan kode ke modul ikut menjelaskan penurunannya. Rincian struktur ada di [arsitektur](architecture.md) dan rute per controller ada di [kontrak API](api.md).

- Di PHP, section yang sebelumnya terselip di antara bagian layout sekarang bisa dicari dari nama menu di `pages/`. Form dan popup tetap dipanggil pada urutan DOM semula.
- Di CSS, `variables.css`, `base.css`, dan `layout.css` memisahkan fondasi. Bagian fitur, tabel, feedback, dropdown, dan aturan responsif dipindahkan sesuai blok aslinya. File penyempurnaan yang dimuat belakangan mempertahankan prioritas selector lama. Satu path relatif foto hero disesuaikan dari folder CSS baru.
- Di JavaScript, request dan state mempunyai satu tempat masing-masing. Fungsi navigasi menerima daftar pemuat halaman dari entry point. Kode render pindah ke modul fitur dan modal/struk ke komponen bersama. Empat handler markup dinamis tetap diekspos melalui `window` untuk menjaga alur klik.
- Di backend, repository dipakai hanya untuk rangkaian query yang terkait stok dan transaksi. Kedua repository menerima PDO yang sama dari controller. Path upload tetap menunjuk ke folder aset aplikasi. File PHP internal memiliki guard, dan folder `backend/` memiliki aturan akses Apache.

## Hasil regresi

| Pemeriksaan | Status | Bukti |
| --- | --- | --- |
| PHP dan DOM | PASS | 28 file PHP lolos lint. HTML fase pertama cocok dengan 1.040 baris hasil render versi lama setelah normalisasi akhir baris. Pada hasil akhir, perbedaan HTML hanya referensi stylesheet dan script. 87 ID statis unik. |
| CSS dan aset | PASS | Penyusunan ulang impor menghasilkan urutan 2.537 baris yang sama setelah normalisasi path hero. Perbandingan browser atas ukuran dan computed style elemen utama Dashboard cocok di 1280, 820, dan 390 px. Foto hero dan logo dicek di tujuh menu pada ketiga lebar. |
| Modul JS dan DOM | PASS | 15 ES Modules lolos sintaks dan pemeriksaan import/export. Sebanyak 81 target ID literal, tujuh tujuan navigasi, dan dua target dialog ditemukan. |
| Simulasi frontend | PASS | Baseline dan kandidat menghasilkan 24 request dengan urutan, method, dan payload yang sama, termasuk checkout, pencegahan klik berulang, validasi, dan buka/tutup struk pada simulasi. |
| Browser lokal | PASS | Tujuh menu dirender lewat XAMPP dengan data pada KPI, katalog, tabel, dan laporan. Pencarian, filter POS, dialog produk dan stok, keranjang, diskon, kembalian, dan pergantian QRIS diuji tanpa menyimpan perubahan. Browser mencatat 17 stylesheet, 15 modul JS, foto hero, serta enam action baca dan tidak mencatat error atau warning pada sesi uji akhir. |
| Kontrak API | PASS | 52 skenario HTTP dijalankan terhadap baseline dan kandidat. Status, JSON, Content-Type, dan CORS cocok setelah menormalkan timestamp, invoice, dan nama file acak. CRUD, unggah JPEG dan pembacaan file, proteksi relasi, tiga jenis stok, checkout Tunai dan tiga metode nontunai, serta agregasi dashboard/laporan tercakup. |
| Integritas dan file internal | PASS | Stok dan checkout dibatalkan ketika akun fixture ditolak menulis `stock_movements`, termasuk ketika penulisan sebelumnya sempat dijalankan. Sepuluh file PHP internal mengembalikan HTTP 404 kosong pada server PHP pengujian. `config.php`, `database.sql`, dan aset asli cocok dengan `main`. |
| Uji checkout melalui tombol browser, dialog cetak, dan beban akses bersamaan | NOT TESTED | Checkout dan efek basis data sudah diuji melalui API terisolasi. Buka/tutup struk diverifikasi pada simulasi frontend. Cetak fisik, kontensi lock bersamaan, dan perbandingan screenshot piksel demi piksel belum diuji. |

### Pengujian API terisolasi

Fixture menggunakan salinan proyek dan data seed pada proses MariaDB terpisah yang hanya mendengarkan loopback. Pengujian memverifikasi `@@datadir` dan `@@port` sebelum mengimpor seed. Konfigurasi PDO pada salinan pengujian menunjuk ke instance fixture. PHP development server memakai document root salinan yang sama agar upload ikut terisolasi. Koneksi aplikasi utama hanya dipakai untuk membuka halaman dan membaca data.

Untuk mengulang, jalankan MariaDB dengan direktori data dan port uji tersendiri, arahkan konfigurasi pada salinan proyek ke instance tersebut, lalu jalankan `php -S 127.0.0.1:8087 -t <folder-salinan>`. Jalankan permintaan sesuai [kontrak API](api.md). Bandingkan data untuk kasus stok dan checkout berhasil, input invalid, serta kegagalan pencatatan pergerakan stok di database fixture. Periksa stok, transaksi, detail, dan pergerakan setelah masing-masing kasus.

## Temuan lama dan tindak lanjut

- Endpoint edit produk masih menerima nilai negatif yang ditolak oleh sebagian validasi pada tambah produk. Validasi bisnis ini bisa diselaraskan melalui perubahan tersendiri.
- Penyesuaian stok ke nol masih ditolak karena validasi `quantity > 0` berlaku untuk semua jenis pergerakan.
- Penyimpanan foto ke filesystem dan pembaruan `products.image` masih merupakan dua operasi terpisah.
- Jalur laporan dan cetak tetap sama. Uji cetak di perangkat kasir serta pengujian checkout bersamaan layak dilakukan sebelum memakai versi ini secara operasional.

## Git

Perubahan refactoring tersedia sebagai perubahan lokal pada `refactor/modular-structure`. Untuk melihat `main` dengan pekerjaan ini tetap terbuka, jalankan `git worktree add ../storan-main main` dari root repositori. Untuk berpindah di folder yang sama, buat commit lokal di branch refactor setelah meninjau diff, lalu jalankan `git switch main`.
