<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Sembako', 'deskripsi' => 'Kebutuhan pokok seperti beras, minyak goreng, gula, dan tepung.'],
            ['nama_kategori' => 'Minuman', 'deskripsi' => 'Air mineral, teh kemasan, kopi instan, dan minuman ringan.'],
            ['nama_kategori' => 'Makanan Ringan', 'deskripsi' => 'Biskuit, keripik, wafer, dan camilan kemasan.'],
            ['nama_kategori' => 'Alat Tulis', 'deskripsi' => 'Buku tulis, pulpen, pensil, dan perlengkapan kantor/sekolah.'],
            ['nama_kategori' => 'Perlengkapan Rumah', 'deskripsi' => 'Sabun cuci, deterjen, tisu, dan pembersih rumah tangga.'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['nama_kategori' => $cat['nama_kategori']],
                ['deskripsi' => $cat['deskripsi']]
            );
        }
    }
}
