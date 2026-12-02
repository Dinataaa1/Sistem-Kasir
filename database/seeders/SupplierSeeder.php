<?php

namespace Database\Seeders;

use App\Models\StoreSetting;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        StoreSetting::current();

        $suppliers = [
            [
                'kode_supplier' => 'SUP-001',
                'nama_supplier' => 'PT Sumber Pangan Nusantara',
                'no_hp'         => '031-5551200',
                'email'         => 'order@sumberpangan.co.id',
                'alamat'        => 'Jl. Rungkut Industri III No. 18, Surabaya',
            ],
            [
                'kode_supplier' => 'SUP-002',
                'nama_supplier' => 'CV Mitra Jaya Distribusi',
                'no_hp'         => '031-8894321',
                'email'         => 'sales@mitrajaya.id',
                'alamat'        => 'Jl. Margomulyo Indah Blok A-12, Surabaya',
            ],
        ];

        foreach ($suppliers as $sup) {
            Supplier::firstOrCreate(['kode_supplier' => $sup['kode_supplier']], $sup);
        }
    }
}
