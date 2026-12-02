<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\StoreSetting;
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
        $user = auth()->user();
        $status = $request->query('status');
        $metode = $request->query('metode_pembayaran');
        $tanggalMulai = $request->query('tanggal_mulai');
        $tanggalSelesai = $request->query('tanggal_selesai');
        $transactions = [];
        $apiError = false;

        try {
            $baseUrl = config('services.internal_api.base_url');
            $queryParams = array_filter([
                'user_id'           => $user->role === 'kasir' ? $user->id : null,
                'status'            => $status,
                'metode_pembayaran' => $metode,
                'tanggal_mulai'     => $tanggalMulai,
                'tanggal_selesai'   => $tanggalSelesai,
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

        return view('transactions.report', compact(
            'transactions',
            'status',
            'metode',
            'tanggalMulai',
            'tanggalSelesai',
            'apiError'
        ));
    }

    public function exportCsv(Request $request)
    {
        $user = auth()->user();
        $query = Transaction::with(['customer', 'user'])
            ->orderByDesc('tanggal_transaksi');

        if ($user->role === 'kasir') {
            $query->where('user_id', $user->id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }
        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->query('metode_pembayaran'));
        }
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->query('tanggal_mulai'));
        }
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->query('tanggal_selesai'));
        }

        $rows = $query->get();
        $filename = 'laporan-transaksi-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Kode Transaksi', 'Tanggal', 'Pelanggan', 'Kasir', 'Metode', 'Total', 'Bayar', 'Kembalian', 'Status']);
            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->kode_transaksi,
                    $row->tanggal_transaksi?->format('Y-m-d H:i:s'),
                    $row->customer?->nama ?? 'Pelanggan Umum',
                    $row->user?->name ?? '-',
                    strtoupper($row->metode_pembayaran),
                    $row->total_harga,
                    $row->bayar,
                    $row->kembalian,
                    ucfirst($row->status),
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Transaction::with(['customer', 'user', 'items.product'])
            ->orderByDesc('tanggal_transaksi');

        if ($user->role === 'kasir') {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where('kode_transaksi', 'like', "%{$search}%");
        }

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

        if (auth()->user()->role === 'kasir' && $transaction->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke transaksi kasir lain.');
        }

        $setting = StoreSetting::current();

        return view('transactions.show', compact('transaction', 'setting'));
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
