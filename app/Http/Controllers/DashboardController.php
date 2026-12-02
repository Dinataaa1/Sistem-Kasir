<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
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
        ];
        $apiError = false;

        try {
            $baseUrl = config('services.internal_api.base_url');
            $response = Http::timeout(5)->get("{$baseUrl}/api/stats");

            if ($response->successful()) {
                $data = $response->json('data', []);
                $stats = array_merge($stats, $data);
            } else {
                $apiError = true;
            }
        } catch (ConnectionException $e) {
            $apiError = true;
        }

        return view('dashboard', compact('stats', 'apiError'));
    }
}
