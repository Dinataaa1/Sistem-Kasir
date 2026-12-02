# Skenario Demo UAS - Toko Sinar Baru

## Persiapan Sebelum Demo
1. Pastikan `php artisan migrate:fresh --seed` sudah dijalankan.
2. Jalankan dua server secara bersamaan:
   - Terminal 1: `php artisan serve --no-reload --port=8000`
   - Terminal 2: `php artisan serve --no-reload --port=8011`
3. Buka browser ke `http://127.0.0.1:8000` dan siapkan Postman.

---

## Urutan Demo di Depan Penguji

1. **Login Admin & Dashboard Statistik**
   - Masuk sebagai `admin@sinarbaru.id` / `password`.
   - Tunjukkan redirect ke Dashboard (`/`) dan kartu statistik (Total Produk, Stok Menipis, Pelanggan, Transaksi Selesai, Omzet) yang diambil dari `GET /api/stats` via `Http::get()`.
2. **Manajemen Kategori & Restok (Khusus Admin)**
   - Buka `/categories`, tambahkan kategori baru (misal: `Elektronik Ringan`), tunjukkan validasi & data tersimpan.
   - Buka `/products/restock`, tambahkan stok pada salah satu produk yang stoknya menipis, tunjukkan jumlah stok bertambah dan tercatat di tabel Riwayat Mutasi Stok.
3. **Manajemen Produk**
   - Buka `/products`, tambahkan 1 produk baru memilih kategori yang baru dibuat.
   - Buka detail produk (`/products/{id}`) untuk menunjukkan riwayat mutasi stok produk tersebut.
4. **Manajemen Pelanggan**
   - Buka `/customers`, uji pencarian pelanggan dan tambah pelanggan baru (tunjukkan validasi kode/email unik).
   - Buka detail pelanggan untuk melihat riwayat transaksi belanjanya.
5. **Transaksi Kasir (Inti Transaksi)**
   - Buka `/transactions/create`. Tunjukkan nama kasir terisi otomatis dari session login.
   - Pilih beberapa barang beserta jumlahnya, tunjukkan perhitungan subtotal, total, dan kembalian.
   - Simpan transaksi -> otomatis diarahkan ke halaman Struk (`/transactions/{id}`).
   - Cek kembali stok produk yang baru dibeli di `/products`: stok berkurang otomatis dan tercatat mutasi `keluar`.
6. **Pembatalan Transaksi & Pemulihan Stok**
   - Di `/transactions`, klik **Batalkan** pada salah satu transaksi.
   - Tunjukkan status berubah menjadi `Dibatalkan` dan stok produk kembali bertambah otomatis.
7. **Laporan Penjualan (Konsumsi API Internal)**
   - Buka `/transactions/report`, uji filter status & metode pembayaran. Jelaskan bahwa data diambil dari `GET /api/transactions` menggunakan HTTP Client.
8. **Otorisasi Role Kasir**
   - Logout, lalu login sebagai `kasir1@sinarbaru.id` / `password`.
   - Tunjukkan menu **Kategori** dan **Restok** tidak muncul di navbar, dan akses langsung ke `/categories` ditolak dengan `403 Forbidden`.
9. **Pengujian REST API via Postman**
   - `GET http://127.0.0.1:8011/api/products`
   - `GET http://127.0.0.1:8011/api/stats`
   - `POST http://127.0.0.1:8011/api/transactions` (tunjukkan response `201 Created` dan stok produk ikut berkurang).
