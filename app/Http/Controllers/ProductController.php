<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\StoreRestockRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMutation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('kode_produk', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->query('category_id'));
        }

        $products = $query->orderBy('nama_produk')->paginate(10)->withQueryString();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();

        return view('products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $product = Product::create($validated);

            if ($product->stok > 0) {
                StockMutation::create([
                    'product_id' => $product->id,
                    'user_id'    => auth()->id(),
                    'tipe'       => 'masuk',
                    'jumlah'     => $product->stok,
                    'keterangan' => 'Stok awal produk baru',
                ]);
            }

            ActivityLog::record(
                'TAMBAH_PRODUK',
                'Produk',
                "Menambahkan produk {$product->kode_produk} - {$product->nama_produk}",
                null,
                ['harga_jual' => $product->harga_jual, 'stok' => $product->stok]
            );
        });

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $product = Product::with(['category', 'stockMutations' => function ($q) {
            $q->with('user')->latest()->limit(15);
        }])->findOrFail($id);

        return view('products.show', compact('product'));
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::orderBy('nama_kategori')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, string $id)
    {
        $product = Product::findOrFail($id);
        $old = $product->only(['nama_produk', 'harga_beli', 'harga_jual', 'stok']);
        $product->update($request->validated());

        ActivityLog::record(
            'UBAH_PRODUK',
            'Produk',
            "Memperbarui produk {$product->kode_produk} - {$product->nama_produk}",
            $old,
            $product->only(['nama_produk', 'harga_beli', 'harga_jual', 'stok'])
        );

        return redirect()->route('products.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->transactionItems()->exists()) {
            return redirect()->route('products.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah ada dalam riwayat transaksi.');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function restockForm()
    {
        $products = Product::with('category')->orderBy('nama_produk')->get();
        $mutations = StockMutation::with(['product', 'user'])->latest()->paginate(10);

        return view('products.restock', compact('products', 'mutations'));
    }

    public function restockStore(StoreRestockRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
            $product->increment('stok', $validated['jumlah']);

            StockMutation::create([
                'product_id' => $product->id,
                'user_id'    => auth()->id(),
                'tipe'       => 'masuk',
                'jumlah'     => $validated['jumlah'],
                'keterangan' => $validated['keterangan'],
            ]);

            ActivityLog::record(
                'RESTOK_PRODUK',
                'Stok',
                "Menambah stok {$product->nama_produk} sebanyak {$validated['jumlah']} ({$validated['keterangan']})",
                null,
                ['product_id' => $product->id, 'jumlah' => $validated['jumlah']]
            );
        });

        return redirect()->route('products.restock')
            ->with('success', 'Stok barang berhasil ditambahkan dan dicatat ke mutasi.');
    }
}
