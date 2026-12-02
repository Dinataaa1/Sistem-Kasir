<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\Shift;
use App\Models\StockMutation;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionService
{
    /**
     * Membuat transaksi penjualan baru secara atomik:
     * - Mengunci baris produk untuk mencegah race condition stok
     * - Menghitung subtotal, total_harga, dan kembalian di server
     * - Mengurangi stok produk dan mencatat mutasi stok keluar
     */
    public function createTransaction(array $data, int $userId): Transaction
    {
        return DB::transaction(function () use ($data, $userId) {
            $groupedItems = [];
            foreach ($data['items'] as $item) {
                $productId = (int) $item['product_id'];
                $qty = (int) $item['qty'];
                $groupedItems[$productId] = ($groupedItems[$productId] ?? 0) + $qty;
            }

            $totalHarga = 0;
            $preparedItems = [];

            foreach ($groupedItems as $productId => $qty) {
                $product = Product::lockForUpdate()->findOrFail($productId);

                if ($product->stok < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->nama_produk} tidak mencukupi (tersedia: {$product->stok} {$product->satuan}).",
                    ]);
                }

                $subtotal = $product->harga_jual * $qty;
                $totalHarga += $subtotal;

                $preparedItems[] = [
                    'product'      => $product,
                    'qty'          => $qty,
                    'harga_satuan' => $product->harga_jual,
                    'subtotal'     => $subtotal,
                ];
            }

            $bayar = (int) $data['bayar'];
            if ($bayar < $totalHarga) {
                throw ValidationException::withMessages([
                    'bayar' => 'Nominal bayar kurang dari total belanja (Rp ' . number_format($totalHarga, 0, ',', '.') . ').',
                ]);
            }

            $kodeTransaksi = $this->generateKodeTransaksi();
            $activeShift = Shift::where('user_id', $userId)
                ->where('status', 'buka')
                ->latest('waktu_buka')
                ->first();

            $transaction = Transaction::create([
                'kode_transaksi'    => $kodeTransaksi,
                'customer_id'       => $data['customer_id'] ?? null,
                'user_id'           => $userId,
                'shift_id'          => $activeShift?->id,
                'tanggal_transaksi' => now(),
                'total_harga'       => $totalHarga,
                'bayar'             => $bayar,
                'kembalian'         => $bayar - $totalHarga,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'status'            => 'selesai',
                'catatan'           => $data['catatan'] ?? null,
            ]);

            if ($activeShift) {
                if ($data['metode_pembayaran'] === 'tunai') {
                    $activeShift->increment('total_penjualan_tunai', $totalHarga);
                    $activeShift->increment('kas_seharusnya', $totalHarga);
                } else {
                    $activeShift->increment('total_penjualan_nontunai', $totalHarga);
                }
            }

            foreach ($preparedItems as $item) {
                /** @var Product $product */
                $product = $item['product'];

                $transaction->items()->create([
                    'product_id'   => $product->id,
                    'qty'          => $item['qty'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal'     => $item['subtotal'],
                ]);

                $product->decrement('stok', $item['qty']);

                StockMutation::create([
                    'product_id' => $product->id,
                    'user_id'    => $userId,
                    'tipe'       => 'keluar',
                    'jumlah'     => $item['qty'],
                    'keterangan' => "Penjualan {$kodeTransaksi}",
                ]);
            }

            return $transaction->load(['customer', 'user', 'items.product']);
        });
    }

    /**
     * Membatalkan transaksi dan mengembalikan stok produk secara atomik.
     */
    public function cancelTransaction(Transaction $transaction, int $userId): Transaction
    {
        if ($transaction->status === 'dibatalkan') {
            throw ValidationException::withMessages([
                'status' => 'Transaksi ini sudah dibatalkan sebelumnya.',
            ]);
        }

        return DB::transaction(function () use ($transaction, $userId) {
            $transaction->load('items');

            foreach ($transaction->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item->product_id);
                $product->increment('stok', $item->qty);

                StockMutation::create([
                    'product_id' => $product->id,
                    'user_id'    => $userId,
                    'tipe'       => 'masuk',
                    'jumlah'     => $item->qty,
                    'keterangan' => "Pembatalan transaksi {$transaction->kode_transaksi}",
                ]);
            }

            $transaction->update(['status' => 'dibatalkan']);

            if ($transaction->shift_id) {
                $shift = Shift::find($transaction->shift_id);
                if ($shift && $shift->status === 'buka') {
                    if ($transaction->metode_pembayaran === 'tunai') {
                        $shift->decrement('total_penjualan_tunai', min($shift->total_penjualan_tunai, $transaction->total_harga));
                        $shift->decrement('kas_seharusnya', min($shift->kas_seharusnya, $transaction->total_harga));
                    } else {
                        $shift->decrement('total_penjualan_nontunai', min($shift->total_penjualan_nontunai, $transaction->total_harga));
                    }
                }
            }

            ActivityLog::record(
                'BATAL_TRANSAKSI',
                'Transaksi',
                "Membatalkan transaksi {$transaction->kode_transaksi} senilai Rp " . number_format($transaction->total_harga, 0, ',', '.'),
                ['status' => 'selesai'],
                ['status' => 'dibatalkan'],
                $userId
            );

            return $transaction->refresh()->load(['customer', 'user', 'items.product']);
        });
    }

    private function generateKodeTransaksi(): string
    {
        $prefix = 'TRX-' . now()->format('Ymd') . '-';
        $lastCode = Transaction::where('kode_transaksi', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('kode_transaksi');

        $nextNumber = 1;
        if ($lastCode) {
            $lastSeq = (int) substr($lastCode, -4);
            $nextNumber = $lastSeq + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
