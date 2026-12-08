# Arsitektur stora

`index.php` dan `api.php` berada di root repositori. `index.php` merangkai tujuh halaman PHP dan komponen bersama dengan `require` serta path tetap berbasis `__DIR__`. `api.php` menangani request JSON dan multipart pada path relatif terhadap URL aplikasi.

| Lokasi | Tanggung jawab |
| --- | --- |
| `pages/` | Dashboard, POS, produk, persediaan, pergerakan stok, riwayat transaksi, dan laporan. |
| `components/` | Document head, sidebar, topbar, form produk dan stok, konfirmasi, struk, serta toast. |
| `assets/css/` | Design tokens, reset, layout, komponen, gaya fitur, dan aturan responsif. |
| `assets/js/app.js` | Merangkai fitur, mengikat listener, memuat data awal, dan mengoordinasikan refresh. |
| `assets/js/core/` | Klien API, state bersama, navigasi, selector DOM, dan format data. |
| `assets/js/components/` | Dropdown, modal, konfirmasi, struk, dan toast. |
| `assets/js/modules/` | Render dan interaksi per halaman. |
| `backend/controllers/` | Validasi input dan koordinasi tiap operasi API. |
| `backend/repositories/` | Query stok dan transaksi yang digunakan oleh controller. |
| `backend/helpers/` | Pembacaan request, penulisan JSON, dan upload gambar. |
| `config.php`, `database.sql` | Koneksi PDO, definisi skema, dan seed untuk instalasi baru. |

## Alur frontend

Semua section dirender pada dokumen yang sama. Navigasi mengaktifkan section `#page-…`, memperbarui breadcrumb dan hash, lalu memanggil pemuat data halaman. Karena perubahan terjadi di DOM, perpindahan halaman berjalan tanpa reload. Hash juga dibaca saat aplikasi pertama kali dibuka.

Satu modul state menyimpan produk, kategori, dan keranjang. Saat operasi produk, stok, atau checkout berhasil, entry point mengoordinasikan pemuatan ulang data yang relevan. Dependensi balik dari modul fitur ke entry point dihindari dengan meneruskan callback. Empat handler yang dipanggil oleh markup dinamis tetap tersedia di `window` agar klik pada tombol lama tetap berfungsi.

`main.css` menyusun impor dalam urutan cascade versi lama. Sebagian aturan penyempurnaan berada di file lanjutan karena aturan itu harus tetap dimuat setelah aturan dasar maupun media query. Permintaan API dan path gambar pada hasil render tetap relatif terhadap URL aplikasi, termasuk saat dijalankan di subfolder XAMPP.

## Alur backend dan database

Browser memanggil `api.php?action=…`. Router mencocokkan action dan HTTP method, lalu meneruskan instance PDO dari `config.php` ke controller. Controller mengoordinasikan operasi dan mengembalikan JSON lewat helper respons. Query yang sederhana tetap dekat dengan fitur pemakainya. Query locking stok, pencatatan pergerakan, dan penulisan transaksi dikelompokkan di repository.

Kategori dapat dihubungkan ke banyak produk. Satu transaksi memiliki beberapa detail transaksi. Detail transaksi dan pergerakan stok masing-masing menunjuk ke produk. Foreign key menjaga relasi tersebut, sementara detail transaksi menyimpan salinan nama, SKU, dan harga saat penjualan.

Pada checkout, controller menggabungkan kuantitas untuk ID produk yang sama, memulai transaksi PDO, mengunci baris produk dengan `SELECT … FOR UPDATE`, lalu memvalidasi stok dan pembayaran. Penulisan transaksi, detail, pengurangan stok, dan pencatatan pergerakan memakai koneksi PDO yang sama. Semua disimpan dengan satu commit, atau dibatalkan dengan rollback saat gagal. Alur stok manual juga mengunci baris produk sebelum menghitung stok baru.

Upload memakai format multipart dan memvalidasi MIME serta batas ukuran. File tetap disimpan di `assets/products/`, dan kolom `products.image` menyimpan path relatif. Controller dan helper internal diberi guard sebelum bisa dijalankan langsung lewat HTTP.

## Untuk BAB IV dan BAB V

BAB IV bisa menggunakan diagram navigasi dan alur checkout di atas untuk menjelaskan hubungan tampilan, API, dan database. Tunjukkan batas transaksi database pada alur checkout. BAB V bisa merangkum hasil uji aktual dan memisahkan temuan lama dari perbaikan struktur. Gunakan [catatan refactoring](refactoring.md) sebagai acuan.
