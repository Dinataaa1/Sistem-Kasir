<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function __construct(
        private TransactionService $transactionService
    ) {}

    public function index(Request $request)
    {
        $query = Transaction::with(['customer', 'user', 'items.product'])
            ->orderByDesc('tanggal_transaksi');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->query('user_id'));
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

        return TransactionResource::collection($query->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'            => 'required|integer|exists:users,id',
            'customer_id'        => 'nullable|integer|exists:customers,id',
            'metode_pembayaran'  => 'required|in:tunai,qris,transfer',
            'bayar'              => 'required|integer|min:0',
            'catatan'            => 'nullable|string|max:300',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.qty'        => 'required|integer|min:1',
        ]);

        try {
            $transaction = $this->transactionService->createTransaction(
                $validated,
                (int) $validated['user_id']
            );
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validasi transaksi gagal.',
                'errors'  => $e->errors(),
            ], 422);
        }

        return (new TransactionResource($transaction))
            ->response()
            ->setStatusCode(201);
    }

    public function batal(Request $request, string $id)
    {
        $transaction = Transaction::find($id);

        if (! $transaction) {
            return response()->json([
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        $userId = (int) ($request->input('user_id') ?? $transaction->user_id);

        try {
            $updated = $this->transactionService->cancelTransaction($transaction, $userId);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Pembatalan transaksi gagal.',
                'errors'  => $e->errors(),
            ], 422);
        }

        return new TransactionResource($updated);
    }
}
