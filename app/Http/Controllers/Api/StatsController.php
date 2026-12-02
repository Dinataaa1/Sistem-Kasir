<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;

class StatsController extends Controller
{
    public function index()
    {
        $omzetSelesai = (int) Transaction::where('status', 'selesai')->sum('total_harga');
        $omzetHariIni = (int) Transaction::where('status', 'selesai')
            ->whereDate('tanggal_transaksi', today())
            ->sum('total_harga');

        return response()->json([
            'data' => [
                'total_produk'       => Product::count(),
                'stok_menipis'       => Product::where('stok', '<=', 5)->count(),
                'total_pelanggan'    => Customer::count(),
                'transaksi_selesai'  => Transaction::where('status', 'selesai')->count(),
                'transaksi_batal'    => Transaction::where('status', 'dibatalkan')->count(),
                'omzet_total'        => $omzetSelesai,
                'omzet_hari_ini'     => $omzetHariIni,
            ],
        ]);
    }
}
