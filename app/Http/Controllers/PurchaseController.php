<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\StockMutation;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'user', 'items.product'])
            ->orderByDesc('tanggal_pembelian')
            ->orderByDesc('id')
            ->paginate(10);

        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('nama_supplier')->get();
        $products = Product::orderBy('nama_produk')->get();

        return view('purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id'        => 'required|integer|exists:suppliers,id',
            'tanggal_pembelian'  => 'required|date',
            'catatan'            => 'nullable|string|max:300',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.qty'        => 'required|integer|min:1',
            'items.*.harga_beli' => 'required|integer|min:0',
        ]);

        $purchase = DB::transaction(function () use ($validated) {
            $kode = 'PO-' . now()->format('Ymd') . '-' . str_pad((string) (Purchase::count() + 1), 4, '0', STR_PAD_LEFT);
            $totalBiaya = 0;

            foreach ($validated['items'] as $item) {
                $totalBiaya += ((int) $item['qty'] * (int) $item['harga_beli']);
            }

            $purchase = Purchase::create([
                'kode_pembelian'    => $kode,
                'supplier_id'       => $validated['supplier_id'],
                'user_id'           => auth()->id(),
                'tanggal_pembelian' => $validated['tanggal_pembelian'],
                'total_biaya'       => $totalBiaya,
                'catatan'           => $validated['catatan'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                $qty = (int) $item['qty'];
                $hargaBeli = (int) $item['harga_beli'];

                $purchase->items()->create([
                    'product_id' => $product->id,
                    'qty'        => $qty,
                    'harga_beli' => $hargaBeli,
                    'subtotal'   => $qty * $hargaBeli,
                ]);

                $product->increment('stok', $qty);
                $product->update(['harga_beli' => $hargaBeli]);

                StockMutation::create([
                    'product_id' => $product->id,
                    'user_id'    => auth()->id(),
                    'tipe'       => 'masuk',
                    'jumlah'     => $qty,
                    'keterangan' => "Pembelian {$kode}",
                ]);
            }

            ActivityLog::record(
                'PEMBELIAN_STOK',
                'Pembelian',
                "Mencatat pembelian {$kode} senilai Rp " . number_format($totalBiaya, 0, ',', '.'),
                null,
                ['kode_pembelian' => $kode, 'total_biaya' => $totalBiaya]
            );

            return $purchase;
        });

        return redirect()->route('purchases.show', $purchase->id)
            ->with('success', "Pembelian {$purchase->kode_pembelian} berhasil disimpan dan stok bertambah.");
    }

    public function show(string $id)
    {
        $purchase = Purchase::with(['supplier', 'user', 'items.product'])->findOrFail($id);

        return view('purchases.show', compact('purchase'));
    }
}
