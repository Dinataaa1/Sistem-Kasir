<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $isKasir = $user->role === 'kasir';

        $stats = [
            'total_produk'        => 0,
            'stok_menipis'        => 0,
            'total_pelanggan'     => 0,
            'transaksi_selesai'   => 0,
            'transaksi_batal'     => 0,
            'transaksi_hari_ini'  => 0,
            'omzet_total'         => 0,
            'omzet_hari_ini'      => 0,
            'penjualan_7_hari'    => [],
            'rincian_pembayaran'  => [
                'tunai'    => ['total' => 0, 'jumlah' => 0],
                'qris'     => ['total' => 0, 'jumlah' => 0],
                'transfer' => ['total' => 0, 'jumlah' => 0],
            ],
            'produk_stok_menipis' => [],
            'transaksi_terbaru'   => [],
            'active_shift'        => null,
        ];
        $apiError = false;

        $queryParams = [];
        if ($isKasir) {
            $queryParams['user_id'] = $user->id;
        } else {
            if ($request->filled('tanggal_mulai')) {
                $queryParams['tanggal_mulai'] = $request->query('tanggal_mulai');
            }
            if ($request->filled('tanggal_selesai')) {
                $queryParams['tanggal_selesai'] = $request->query('tanggal_selesai');
            }
        }

        try {
            $baseUrl = config('services.internal_api.base_url');
            $response = Http::timeout(5)->get("{$baseUrl}/api/stats", $queryParams);

            if ($response->successful()) {
                $data = $response->json('data', []);
                $stats = array_merge($stats, $data);
            } else {
                $apiError = true;
            }
        } catch (ConnectionException $e) {
            $apiError = true;
        }

        if ($isKasir) {
            return view('dashboard-kasir', compact('stats', 'apiError'));
        }

        return view('dashboard', compact('stats', 'apiError'));
    }
}
