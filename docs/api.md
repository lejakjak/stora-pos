# Kontrak API stora

Panggil `api.php?action=<action>` relatif terhadap URL aplikasi, misalnya `http://localhost/stora/api.php?action=dashboard`, dengan method sesuai tabel. Request tulis memakai JSON, kecuali upload yang memakai `multipart/form-data`. Respons API memakai JSON, kecuali preflight `OPTIONS` yang merespons HTTP 200 dengan body kosong. Nilai desimal dari kolom database dapat tampil sebagai string sesuai hasil PDO.

| Action | Method | Input | Respons sukses | Controller |
| --- | --- | --- | --- | --- |
| `dashboard` | GET | — | 200, objek `today`, `counts`, `recent`, `alerts`, `best`, `payments` | Dashboard |
| `categories` | GET | — | 200, daftar `{id, name}` | Product |
| `products` | GET | Query `q` opsional untuk nama, SKU, atau barcode | 200, daftar produk dengan nama kategori di `category` | Product |
| `products` | POST | JSON data produk | 201, `{message, id}` | Product |
| `products` | PUT | JSON data produk dengan `id` | 200, `{message}` | Product |
| `products` | DELETE | Query `id` | 200, `{message}` | Product |
| `upload-product-image` | POST | Multipart `product_id` dan `image` | 200, `{message, image}` | Product |
| `stock` | POST | JSON `product_id`, `quantity`, `type`, `note` opsional | 200, `{message, stock}` | Stock |
| `movements` | GET | — | 200, maksimal 100 pergerakan dengan `name`, `sku`, dan `unit` | Stock |
| `transactions` | GET | — | 200, maksimal 100 transaksi terbaru | Transaction |
| `checkout` | POST | JSON `items`, `payment_method`, `discount`, dan `paid` untuk Tunai | 200, `{message, invoice_no, subtotal, discount, total, change}` | Transaction |
| `report` | GET | — | 200, `{sales: [{day, total, count}]}` untuk tujuh hari terakhir | Report |

Data produk berisi `name`, `sku`, `cost_price`, `selling_price`, dan `stock`. Kolom tambahan yang didukung adalah `barcode`, `category_id`, `unit`, `min_stock`, `expiry_date`, dan `supplier`. Foto dikirim lewat endpoint upload sebagai JPEG, PNG, atau WebP, maksimal 3 MB.

Jenis pergerakan stok manual adalah `Masuk`, `Keluar`, dan `Penyesuaian`. Jenis default adalah `Masuk`. Setiap elemen `items` di checkout memiliki `product_id` dan `quantity`. Metode pembayaran yang diterima adalah `Tunai` (default), `QRIS`, `Transfer Bank`, dan `Kartu Debit`. Diskon default adalah nol. Untuk nontunai, backend menetapkan nominal bayar sama dengan total dan kembalian nol.

| Status | Kondisi |
| --- | --- |
| 404 | Action/method tidak ada, atau produk yang dicari oleh upload, operasi stok, maupun checkout tidak ditemukan. |
| 422 | Validasi input gagal, format/ukuran upload ditolak, stok kurang, atau pembayaran tidak valid. |
| 500 | Kegagalan database atau server. Pelanggaran constraint SQLSTATE `23000` tetap menggunakan pesan terkait SKU atau relasi dan status 500 pada jalur penanganan PDO umum. |

Respons error menggunakan objek `{error}`. Pesannya berasal dari validasi atau penanganan exception sesuai jalur yang sudah ada. Tabel ini mendokumentasikan kontrak lama yang dipertahankan, termasuk status yang mungkin berbeda dari konvensi REST yang umum.
