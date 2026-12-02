<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Shift;
use App\Models\Transaction;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->query('user_id');
        $startDate = $request->query('tanggal_mulai');
        $endDate = $request->query('tanggal_selesai');

        $baseQuery = Transaction::query();
        if ($userId) {
            $baseQuery->where('user_id', $userId);
        }
        if ($startDate) {
            $baseQuery->whereDate('tanggal_transaksi', '>=', $startDate);
        }
        if ($endDate) {
            $baseQuery->whereDate('tanggal_transaksi', '<=', $endDate);
        }

        $omzetSelesai = (int) (clone $baseQuery)->where('status', 'selesai')->sum('total_harga');
        $transaksiSelesai = (clone $baseQuery)->where('status', 'selesai')->count();
        $transaksiBatal = (clone $baseQuery)->where('status', 'dibatalkan')->count();

        $todayQuery = Transaction::where('status', 'selesai')->whereDate('tanggal_transaksi', today());
        if ($userId) {
            $todayQuery->where('user_id', $userId);
        }
        $omzetHariIni = (int) (clone $todayQuery)->sum('total_harga');
        $transaksiHariIni = (clone $todayQuery)->count();

        $metodeTotals = (clone $baseQuery)
            ->where('status', 'selesai')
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

        $transaksiTerbaru = (clone $baseQuery)
            ->with(['customer', 'user'])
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
            $dayQuery = Transaction::where('status', 'selesai')->whereDate('tanggal_transaksi', $date);
            if ($userId) {
                $dayQuery->where('user_id', $userId);
            }
            $penjualan7Hari[] = [
                'tanggal' => $date->format('d/m'),
                'hari'    => $date->translatedFormat('D'),
                'total'   => (int) $dayQuery->sum('total_harga'),
            ];
        }

        $activeShift = null;
        if ($userId) {
            $shift = Shift::where('user_id', $userId)
                ->where('status', 'buka')
                ->latest('waktu_buka')
                ->first();

            if ($shift) {
                $activeShift = [
                    'id'                       => $shift->id,
                    'waktu_buka'               => $shift->waktu_buka->format('d/m/Y H:i'),
                    'modal_awal'               => $shift->modal_awal,
                    'total_penjualan_tunai'    => $shift->total_penjualan_tunai,
                    'total_penjualan_nontunai' => $shift->total_penjualan_nontunai,
                    'kas_seharusnya'           => $shift->kas_seharusnya,
                    'status'                   => $shift->status,
                ];
            }
        }

        return response()->json([
            'data' => [
                'total_produk'         => Product::count(),
                'stok_menipis'         => Product::where('stok', '<=', 5)->count(),
                'total_pelanggan'      => Customer::count(),
                'transaksi_selesai'    => $transaksiSelesai,
                'transaksi_batal'      => $transaksiBatal,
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
                'active_shift'         => $activeShift,
            ],
        ]);
    }
}
