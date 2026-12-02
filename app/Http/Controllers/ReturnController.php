<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\ReturnOrder;
use App\Models\StockMutation;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturnController extends Controller
{
    public function index()
    {
        $returns = ReturnOrder::with(['transaction', 'user', 'items.product'])
            ->orderByDesc('tanggal_retur')
            ->paginate(10);

        return view('returns.index', compact('returns'));
    }

    public function create(Request $request)
    {
        $transactions = Transaction::where('status', 'selesai')
            ->orderByDesc('tanggal_transaksi')
            ->limit(30)
            ->get();

        $selectedTransaction = null;
        if ($request->filled('transaction_id')) {
            $selectedTransaction = Transaction::with(['items.product', 'customer'])
                ->where('status', 'selesai')
                ->find($request->query('transaction_id'));
        }

        return view('returns.create', compact('transactions', 'selectedTransaction'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaction_id' => 'required|integer|exists:transactions,id',
            'alasan'         => 'required|string|max:255',
            'items'          => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.qty'        => 'required|integer|min:0',
        ]);

        $transaction = Transaction::with('items')->findOrFail($validated['transaction_id']);

        if ($transaction->status !== 'selesai') {
            throw ValidationException::withMessages([
                'transaction_id' => 'Hanya transaksi berstatus selesai yang dapat diretur.',
            ]);
        }

        $returnOrder = DB::transaction(function () use ($validated, $transaction) {
            $soldItems = $transaction->items->keyBy('product_id');
            $totalRefund = 0;
            $prepared = [];

            foreach ($validated['items'] as $row) {
                $qty = (int) $row['qty'];
                if ($qty <= 0) {
                    continue;
                }

                $productId = (int) $row['product_id'];
                $sold = $soldItems->get($productId);

                if (! $sold || $qty > $sold->qty) {
                    throw ValidationException::withMessages([
                        'items' => 'Jumlah retur melebihi jumlah barang pada invoice transaksi.',
                    ]);
                }

                $subtotal = $sold->harga_satuan * $qty;
                $totalRefund += $subtotal;
                $prepared[] = [
                    'product_id'   => $productId,
                    'qty'          => $qty,
                    'harga_satuan' => $sold->harga_satuan,
                    'subtotal'     => $subtotal,
                ];
            }

            if (empty($prepared)) {
                throw ValidationException::withMessages([
                    'items' => 'Masukkan minimal 1 barang yang diretur (qty > 0).',
                ]);
            }

            $kodeRetur = 'RTR-' . now()->format('Ymd') . '-' . str_pad((string) (ReturnOrder::count() + 1), 4, '0', STR_PAD_LEFT);

            $retur = ReturnOrder::create([
                'kode_retur'     => $kodeRetur,
                'transaction_id' => $transaction->id,
                'user_id'        => auth()->id(),
                'tanggal_retur'  => now(),
                'total_refund'   => $totalRefund,
                'alasan'         => $validated['alasan'],
            ]);

            foreach ($prepared as $item) {
                $retur->items()->create($item);

                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                $product->increment('stok', $item['qty']);

                StockMutation::create([
                    'product_id' => $product->id,
                    'user_id'    => auth()->id(),
                    'tipe'       => 'masuk',
                    'jumlah'     => $item['qty'],
                    'keterangan' => "Retur {$kodeRetur} ({$transaction->kode_transaksi})",
                ]);
            }

            ActivityLog::record(
                'RETUR_BARANG',
                'Retur',
                "Memproses retur {$kodeRetur} untuk {$transaction->kode_transaksi} senilai Rp " . number_format($totalRefund, 0, ',', '.'),
                null,
                ['kode_retur' => $kodeRetur, 'total_refund' => $totalRefund]
            );

            return $retur;
        });

        return redirect()->route('returns.index')
            ->with('success', "Retur {$returnOrder->kode_retur} berhasil diproses dan stok dikembalikan.");
    }
}
