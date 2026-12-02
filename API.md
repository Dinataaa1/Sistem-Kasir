# Dokumentasi REST API - Toko Sinar Baru

Base URL (server API lokal): `http://127.0.0.1:8011/api`

---

## 1. Statistik Toko
- **Endpoint:** `GET /api/stats`
- **Response `200 OK`:**
  ```json
  {
      "data": {
          "total_produk": 18,
          "stok_menipis": 2,
          "total_pelanggan": 13,
          "transaksi_selesai": 5,
          "transaksi_batal": 1,
          "omzet_total": 450000,
          "omzet_hari_ini": 450000
      }
  }
  ```

---

## 2. Produk (`/api/products`)

| Method | Endpoint | Keterangan | Status Sukses |
|---|---|---|---|
| `GET` | `/api/products` | Daftar produk (pagination + `?search=`) | `200 OK` |
| `POST` | `/api/products` | Tambah produk baru | `201 Created` |
| `GET` | `/api/products/{id}` | Detail produk | `200 OK` / `404` |
| `PUT` | `/api/products/{id}` | Update produk | `200 OK` / `404` |
| `DELETE` | `/api/products/{id}` | Hapus produk (jika belum dipakai transaksi) | `200 OK` / `422` |

---

## 3. Pelanggan (`/api/customers`)

| Method | Endpoint | Keterangan | Status Sukses |
|---|---|---|---|
| `GET` | `/api/customers` | Daftar pelanggan (pagination) | `200 OK` |
| `GET` | `/api/customers/{id}` | Detail pelanggan | `200 OK` / `404` |

---

## 4. Transaksi Penjualan (`/api/transactions`)

| Method | Endpoint | Keterangan | Status Sukses |
|---|---|---|---|
| `GET` | `/api/transactions` | Daftar transaksi (filter `?status=` dan `?metode_pembayaran=`) | `200 OK` |
| `POST` | `/api/transactions` | Buat transaksi baru (potong stok + catat mutasi) | `201 Created` / `422` |
| `PUT` | `/api/transactions/{id}/batal` | Batalkan transaksi (kembalikan stok + catat mutasi) | `200 OK` / `404` / `422` |

### Contoh Payload `POST /api/transactions`
```json
{
    "user_id": 2,
    "customer_id": 1,
    "metode_pembayaran": "qris",
    "bayar": 100000,
    "items": [
        { "product_id": 1, "qty": 1 },
        { "product_id": 4, "qty": 2 }
    ]
}
```
