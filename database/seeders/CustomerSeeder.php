<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $manualCustomers = [
            [
                'kode_pelanggan' => 'PLG-0001',
                'nama'           => 'Rina Kusuma',
                'no_hp'          => '081234567890',
                'email'          => 'rina.kusuma@gmail.com',
                'alamat'         => 'Jl. Keputih Tegal No. 14, Surabaya',
                'status'         => 'aktif',
            ],
            [
                'kode_pelanggan' => 'PLG-0002',
                'nama'           => 'Dedi Pratama',
                'no_hp'          => '081398765432',
                'email'          => 'dedi.pratama@gmail.com',
                'alamat'         => 'Jl. Gebang Lor No. 22, Surabaya',
                'status'         => 'aktif',
            ],
            [
                'kode_pelanggan' => 'PLG-0003',
                'nama'           => 'Hendra Wijaya',
                'no_hp'          => '085611223344',
                'email'          => 'hendra.wijaya@gmail.com',
                'alamat'         => 'Jl. Mulyosari Tengah No. 7, Surabaya',
                'status'         => 'nonaktif',
            ],
        ];

        foreach ($manualCustomers as $c) {
            Customer::firstOrCreate(['kode_pelanggan' => $c['kode_pelanggan']], $c);
        }

        Customer::factory()->count(10)->create();
    }
}
