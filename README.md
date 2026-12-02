# Toko Sinar Baru - Sistem Kasir & Manajemen Stok

Aplikasi manajemen kasir (Point of Sale) dan inventaris toko berbasis **Laravel 12** yang dibuat untuk memenuhi Tugas Akhir / Projek UAS Mata Kuliah Pemrograman Framework.

Aplikasi ini menggunakan arsitektur MVC dengan pemisahan logika transaksi pada service layer, autentikasi session, pembagian hak akses berbasis role, penyediaan REST API (JSON), serta konsumsi API internal dari sisi Blade.

---

## Struktur Tabel Database (7 Tabel Domain + Sistem)

1. `users` — Akun pengguna (`admin` dan `kasir`).
2. `categories` — Kategori barang.
3. `products` — Master data barang (kode, nama, harga beli, harga jual, stok, satuan).
4. `customers` — Data pelanggan/member toko.
5. `transactions` — Header transaksi penjualan (kode transaksi, kasir, pelanggan, total, bayar, kembalian, metode pembayaran, status).
6. `transaction_items` — Detail barang pada setiap transaksi (`qty`, `harga_satuan`, `subtotal`).
7. `stock_mutations` — Riwayat mutasi stok (`masuk`/`keluar`) yang tercatat otomatis saat penjualan, pembatalan transaksi, maupun restok barang.

### Relasi Antar Tabel (ERD)

```mermaid
erDiagram
    users ||--o{ transactions : "memproses"
    users ||--o{ stock_mutations : "mencatat"
    customers ||--o{ transactions : "melakukan"
    categories ||--o{ products : "mengelompokkan"
    products ||--o{ transaction_items : "terjual_di"
    products ||--o{ stock_mutations : "memiliki_mutasi"
    transactions ||--|{ transaction_items : "memuat"
```

---

## Fitur Utama

- **Autentikasi & Otorisasi**: Login/logout berbasis session (`auth` middleware), pembatasan akses `admin` melalui `CheckAdminRole` untuk menu Kategori dan Restok Barang, serta halaman Profil & Ganti Password.
- **Transaksi Kasir Atomik (`TransactionService`)**:
  - Validasi ketersediaan stok sebelum transaksi disimpan.
  - Perhitungan subtotal, total belanja, dan kembalian dilakukan di sisi server di dalam `DB::transaction()` dengan `lockForUpdate()`.
  - Otomatis mengurangi stok produk dan mencatat `stock_mutations` bertipe `keluar`.
  - Fitur pembatalan transaksi yang mengembalikan stok produk dan mencatat mutasi `masuk`.
- **REST API & Konsumsi API Internal**:
  - Endpoint `/api/products`, `/api/customers`, `/api/transactions`, dan `/api/stats` menggunakan API Resource.
  - Halaman **Dashboard** (`/`) dan **Laporan Penjualan** (`/transactions/report`) mengonsumsi API internal menggunakan Laravel HTTP Client (`Http::get()`).
- **Seeder, Factory & Custom Pagination**: Data dummy lokal Indonesia (`id_ID`) dan tampilan pagination mandiri tanpa framework CSS eksternal.

---

## Akun Demo Pengujian

Password untuk semua akun: `password`

| Role | Nama | Email | Hak Akses |
|---|---|---|---|
| Admin | Bambang Sutrisno | `admin@sinarbaru.id` | Semua menu termasuk Kategori & Restok |
| Kasir 1 | Siti Rahmawati | `kasir1@sinarbaru.id` | Dashboard, Produk, Pelanggan, Transaksi, Laporan, Profil |
| Kasir 2 | Ahmad Fauzi | `kasir2@sinarbaru.id` | Dashboard, Produk, Pelanggan, Transaksi, Laporan, Profil |

---

## Cara Menjalankan Project

1. **Clone repository dan masuk ke folder project:**
   ```bash
   git clone <url-repository-baru-anda>
   cd uas-kasir
   ```
2. **Install dependensi:**
   ```bash
   composer install
   ```
3. **Salin file `.env` dan generate key:**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Pastikan pada `.env` terdapat konfigurasi:
   ```env
   APP_FAKER_LOCALE=id_ID
   DB_CONNECTION=sqlite
   INTERNAL_API_URL=http://127.0.0.1:8011
   ```
4. **Jalankan migrasi dan seeder:**
   ```bash
   php artisan migrate:fresh --seed
   ```
5. **Jalankan dua server lokal secara bersamaan** (dibutuhkan agar Dashboard & Laporan dapat memanggil API internal tanpa deadlock):
   - Terminal 1 (Web utama):
     ```bash
     php artisan serve --no-reload --port=8000
     ```
   - Terminal 2 (API internal):
     ```bash
     php artisan serve --no-reload --port=8011
     ```
6. Buka browser pada `http://127.0.0.1:8000`.

---

## Dokumentasi Tambahan
- [DEMO.md](DEMO.md) — Skenario langkah demi langkah demo aplikasi.
- [API.md](API.md) — Daftar endpoint REST API beserta contoh request & response.
