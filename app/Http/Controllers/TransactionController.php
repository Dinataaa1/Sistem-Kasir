<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TransactionController extends Controller
{
    public function __construct(
        private TransactionService $transactionService
    ) {}

    public function report(Request $request)
    {
        $status = $request->query('status');
        $metode = $request->query('metode_pembayaran');
        $transactions = [];
        $apiError = false;

        try {
            $baseUrl = config('services.internal_api.base_url');
            $queryParams = array_filter([
                'status'            => $status,
                'metode_pembayaran' => $metode,
            ]);

            $response = Http::timeout(5)->get("{$baseUrl}/api/transactions", $queryParams);

            if ($response->successful()) {
                $transactions = $response->json('data', []);
            } else {
                $apiError = true;
            }
        } catch (ConnectionException $e) {
            $apiError = true;
        }

        return view('transactions.report', compact('transactions', 'status', 'metode', 'apiError'));
    }

    public function index(Request $request)
    {
        $query = Transaction::with(['customer', 'user', 'items.product'])
            ->orderByDesc('tanggal_transaksi');

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $transactions = $query->paginate(10)->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();
        $customers = Customer::where('status', 'aktif')->orderBy('nama')->get();
        $products = Product::with('category')
            ->where('stok', '>', 0)
            ->orderBy('nama_produk')
            ->get();

        return view('transactions.create', compact('categories', 'customers', 'products'));
    }

    public function store(StoreTransactionRequest $request)
    {
        $transaction = $this->transactionService->createTransaction(
            $request->validated(),
            (int) auth()->id()
        );

        return redirect()->route('transactions.show', $transaction->id)
            ->with('success', "Transaksi {$transaction->kode_transaksi} berhasil disimpan.");
    }

    public function show(string $id)
    {
        $transaction = Transaction::with(['customer', 'user', 'items.product'])->findOrFail($id);

        return view('transactions.show', compact('transaction'));
    }

    public function batal(string $id)
    {
        $transaction = Transaction::findOrFail($id);

        $this->transactionService->cancelTransaction($transaction, (int) auth()->id());

        return redirect()->route('transactions.index')
            ->with('success', "Transaksi {$transaction->kode_transaksi} dibatalkan dan stok dikembalikan.");
    }

    public function destroy(string $id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->status === 'selesai') {
            return redirect()->route('transactions.index')
                ->with('error', 'Transaksi yang masih berstatus selesai tidak dapat dihapus langsung. Batalkan transaksi terlebih dahulu.');
        }

        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Riwayat transaksi dibatalkan berhasil dihapus.');
    }
}
