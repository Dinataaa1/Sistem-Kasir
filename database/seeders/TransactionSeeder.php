<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Services\TransactionService;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        if (Transaction::count() > 0) {
            return;
        }

        $kasir1 = User::where('email', 'kasir1@sinarbaru.id')->first() ?? User::first();
        $kasir2 = User::where('email', 'kasir2@sinarbaru.id')->first() ?? User::first();
        $customers = Customer::where('status', 'aktif')->get();
        $products = Product::where('stok', '>=', 5)->get();

        if (! $kasir1 || $products->count() < 3) {
            return;
        }

        $service = app(TransactionService::class);
        $metodes = ['tunai', 'qris', 'transfer'];

        for ($i = 0; $i < 6; $i++) {
            $pickedProducts = $products->random(rand(2, 3));
            $items = [];
            $estimasiTotal = 0;

            foreach ($pickedProducts as $product) {
                $qty = rand(1, 2);
                $items[] = [
                    'product_id' => $product->id,
                    'qty'        => $qty,
                ];
                $estimasiTotal += ($product->harga_jual * $qty);
            }

            $kasir = ($i % 2 === 0) ? $kasir1 : $kasir2;
            $customer = ($i === 0 || $customers->isEmpty()) ? null : $customers->random();

            $trx = $service->createTransaction([
                'customer_id'       => $customer?->id,
                'metode_pembayaran' => $metodes[$i % count($metodes)],
                'bayar'             => $estimasiTotal + 10000,
                'catatan'           => $i === 0 ? 'Pembelian pelanggan umum' : null,
                'items'             => $items,
            ], $kasir->id);

            // Buat 1 transaksi berstatus dibatalkan sebagai contoh
            if ($i === 5) {
                $service->cancelTransaction($trx, $kasir->id);
            }
        }
    }
}
