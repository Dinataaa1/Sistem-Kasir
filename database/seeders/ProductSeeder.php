<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMutation;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $sembako = Category::where('nama_kategori', 'Sembako')->first();
        $minuman = Category::where('nama_kategori', 'Minuman')->first();
        $snack   = Category::where('nama_kategori', 'Makanan Ringan')->first();
        $atk     = Category::where('nama_kategori', 'Alat Tulis')->first();
        $rumah   = Category::where('nama_kategori', 'Perlengkapan Rumah')->first();

        $manualProducts = [
            ['kode_produk' => 'PRD-0001', 'nama_produk' => 'Beras Pandan Wangi 5kg', 'category_id' => $sembako?->id, 'harga_beli' => 65000, 'harga_jual' => 74000, 'stok' => 25, 'satuan' => 'karung'],
            ['kode_produk' => 'PRD-0002', 'nama_produk' => 'Minyak Goreng 2L', 'category_id' => $sembako?->id, 'harga_beli' => 31000, 'harga_jual' => 36000, 'stok' => 30, 'satuan' => 'pouch'],
            ['kode_produk' => 'PRD-0003', 'nama_produk' => 'Gula Pasir Kristal 1kg', 'category_id' => $sembako?->id, 'harga_beli' => 15000, 'harga_jual' => 18000, 'stok' => 4, 'satuan' => 'bungkus'],
            ['kode_produk' => 'PRD-0004', 'nama_produk' => 'Air Mineral 600ml', 'category_id' => $minuman?->id, 'harga_beli' => 2500, 'harga_jual' => 4000, 'stok' => 60, 'satuan' => 'botol'],
            ['kode_produk' => 'PRD-0005', 'nama_produk' => 'Kopi Kapal Api Special', 'category_id' => $minuman?->id, 'harga_beli' => 12000, 'harga_jual' => 15000, 'stok' => 20, 'satuan' => 'pack'],
            ['kode_produk' => 'PRD-0006', 'nama_produk' => 'Teh Botol Sosro 450ml', 'category_id' => $minuman?->id, 'harga_beli' => 4000, 'harga_jual' => 6000, 'stok' => 35, 'satuan' => 'botol'],
            ['kode_produk' => 'PRD-0007', 'nama_produk' => 'Keripik Kentang 68g', 'category_id' => $snack?->id, 'harga_beli' => 8500, 'harga_jual' => 11000, 'stok' => 3, 'satuan' => 'bungkus'],
            ['kode_produk' => 'PRD-0008', 'nama_produk' => 'Buku Tulis Sinar Dunia 38 Lbr', 'category_id' => $atk?->id, 'harga_beli' => 3500, 'harga_jual' => 5000, 'stok' => 50, 'satuan' => 'pcs'],
            ['kode_produk' => 'PRD-0009', 'nama_produk' => 'Pulpen Gel Hitam 0.5mm', 'category_id' => $atk?->id, 'harga_beli' => 2500, 'harga_jual' => 4000, 'stok' => 45, 'satuan' => 'pcs'],
            ['kode_produk' => 'PRD-0010', 'nama_produk' => 'Deterjen Bubuk 800g', 'category_id' => $rumah?->id, 'harga_beli' => 18000, 'harga_jual' => 22000, 'stok' => 18, 'satuan' => 'bungkus'],
        ];

        foreach ($manualProducts as $item) {
            $product = Product::firstOrCreate(
                ['kode_produk' => $item['kode_produk']],
                $item
            );

            if ($admin && $product->wasRecentlyCreated) {
                StockMutation::create([
                    'product_id' => $product->id,
                    'user_id'    => $admin->id,
                    'tipe'       => 'masuk',
                    'jumlah'     => $product->stok,
                    'keterangan' => 'Stok awal inventaris toko',
                ]);
            }
        }

        // Tambah 8 produk acak via factory agar pagination aktif
        Product::factory()->count(8)->create();
    }
}
