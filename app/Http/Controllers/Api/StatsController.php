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
        $transaksiHariIni = Transaction::where('status', 'selesai')
            ->whereDate('tanggal_transaksi', today())
            ->count();

        $metodeTotals = Transaction::where('status', 'selesai')
            ->selectRaw('metode_pembayaran, COALESCE(SUM(total_harga), 0) as total, COUNT(*) as jumlah')
            ->groupBy('metode_pembayaran')
            ->get()
            ->keyBy('metode_pembayaran');

        $stokMenipisList = Product::with('category')
            ->where('stok', '<=', 5)
            ->orderBy('stok')
            ->limit(5)
            ->get()
            ->map(fn ($p) => [
                'id'          => $p->id,
                'kode_produk' => $p->kode_produk,
                'nama_produk' => $p->nama_produk,
                'kategori'    => $p->category?->nama_kategori ?? '-',
                'stok'        => $p->stok,
                'satuan'      => $p->satuan,
            ]);

        $transaksiTerbaru = Transaction::with(['customer', 'user'])
            ->orderByDesc('tanggal_transaksi')
            ->limit(5)
            ->get()
            ->map(fn ($t) => [
                'id'                => $t->id,
                'kode_transaksi'    => $t->kode_transaksi,
                'tanggal_transaksi' => $t->tanggal_transaksi?->format('d/m/Y H:i'),
                'pelanggan'         => $t->customer?->nama ?? 'Pelanggan Umum',
                'kasir'             => $t->user?->name ?? '-',
                'metode_pembayaran' => $t->metode_pembayaran,
                'total_harga'       => $t->total_harga,
                'status'            => $t->status,
            ]);

        $penjualan7Hari = [];
        for ($d = 6; $d >= 0; $d--) {
            $date = today()->subDays($d);
            $totalHari = (int) Transaction::where('status', 'selesai')
                ->whereDate('tanggal_transaksi', $date)
                ->sum('total_harga');
            $penjualan7Hari[] = [
                'tanggal' => $date->format('d/m'),
                'hari'    => $date->translatedFormat('D'),
                'total'   => $totalHari,
            ];
        }

        return response()->json([
            'data' => [
                'total_produk'         => Product::count(),
                'stok_menipis'         => Product::where('stok', '<=', 5)->count(),
                'total_pelanggan'      => Customer::count(),
                'transaksi_selesai'    => Transaction::where('status', 'selesai')->count(),
                'transaksi_batal'      => Transaction::where('status', 'dibatalkan')->count(),
                'transaksi_hari_ini'   => $transaksiHariIni,
                'omzet_total'          => $omzetSelesai,
                'omzet_hari_ini'       => $omzetHariIni,
                'penjualan_7_hari'     => $penjualan7Hari,
                'rincian_pembayaran'   => [
                    'tunai'    => [
                        'total'  => (int) ($metodeTotals['tunai']->total ?? 0),
                        'jumlah' => (int) ($metodeTotals['tunai']->jumlah ?? 0),
                    ],
                    'qris'     => [
                        'total'  => (int) ($metodeTotals['qris']->total ?? 0),
                        'jumlah' => (int) ($metodeTotals['qris']->jumlah ?? 0),
                    ],
                    'transfer' => [
                        'total'  => (int) ($metodeTotals['transfer']->total ?? 0),
                        'jumlah' => (int) ($metodeTotals['transfer']->jumlah ?? 0),
                    ],
                ],
                'produk_stok_menipis'  => $stokMenipisList,
                'transaksi_terbaru'    => $transaksiTerbaru,
            ],
        ]);
    }
}
