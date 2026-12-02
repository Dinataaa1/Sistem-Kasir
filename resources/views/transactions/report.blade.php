@extends('layouts.app')

@section('title', 'Laporan Penjualan - SinarPOS')
@section('page_title', auth()->user()->role === 'kasir' ? 'Laporan Penjualan Saya' : 'Laporan Penjualan')

@section('content')
    <div class="card">
        <div class="page-header no-print">
            <h2>{{ auth()->user()->role === 'kasir' ? 'Laporan Penjualan Saya' : 'Laporan Transaksi Penjualan' }}</h2>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a href="{{ route('transactions.report.export', request()->query()) }}" class="btn btn-success">Export Excel (CSV)</a>
                <button type="button" class="btn btn-secondary" onclick="window.print()">Cetak Laporan</button>
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Daftar Transaksi</a>
            </div>
        </div>

        @if ($apiError)
            <div class="alert alert-error">
                Tidak dapat menghubungi server API internal (<code>{{ config('services.internal_api.base_url') }}/api/transactions</code>). Pastikan server API kedua sedang berjalan.
            </div>
        @endif

        <form method="GET" action="{{ route('transactions.report') }}" class="filter-bar no-print">
            <div style="min-width: 150px;">
                <label for="tanggal_mulai">Dari Tanggal</label>
                <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ $tanggalMulai }}">
            </div>
            <div style="min-width: 150px;">
                <label for="tanggal_selesai">Sampai Tanggal</label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ $tanggalSelesai }}">
            </div>
            <div style="min-width: 160px;">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Semua Status</option>
                    <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="dibatalkan" {{ $status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div style="min-width: 160px;">
                <label for="metode_pembayaran">Metode Pembayaran</label>
                <select id="metode_pembayaran" name="metode_pembayaran">
                    <option value="">Semua Metode</option>
                    <option value="tunai" {{ $metode === 'tunai' ? 'selected' : '' }}>Tunai</option>
                    <option value="qris" {{ $metode === 'qris' ? 'selected' : '' }}>QRIS</option>
                    <option value="transfer" {{ $metode === 'transfer' ? 'selected' : '' }}>Transfer</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn">Terapkan Filter</button>
                @if ($status || $metode || $tanggalMulai || $tanggalSelesai)
                    <a href="{{ route('transactions.report') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        @php
            $totalOmzetLaporan = collect($transactions)
                ->where('status', 'selesai')
                ->sum('total_harga');
        @endphp

        <p style="color: var(--text-muted); font-size: 13px;">
            Menampilkan <strong>{{ count($transactions) }}</strong> transaksi dari <code>GET /api/transactions</code>.
            Total omzet (status selesai): <strong style="color: var(--text);">Rp {{ number_format($totalOmzetLaporan, 0, ',', '.') }}</strong>
        </p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Kasir</th>
                    <th>Item Belanja</th>
                    <th>Metode</th>
                    <th class="num">Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $index => $trx)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><code>{{ $trx['kode_transaksi'] ?? '-' }}</code></td>
                        <td>{{ $trx['tanggal_transaksi'] ?? '-' }}</td>
                        <td>{{ $trx['pelanggan']['nama'] ?? 'Pelanggan Umum' }}</td>
                        <td>{{ $trx['kasir']['nama'] ?? '-' }}</td>
                        <td>
                            @if (!empty($trx['items']))
                                <ul style="margin: 0; padding-left: 16px;">
                                    @foreach ($trx['items'] as $item)
                                        <li>{{ $item['nama_produk'] ?? '-' }} &times; {{ $item['qty'] ?? 0 }}</li>
                                    @endforeach
                                </ul>
                            @else
                                -
                            @endif
                        </td>
                        <td><span class="badge badge-blue">{{ strtoupper($trx['metode_pembayaran'] ?? '-') }}</span></td>
                        <td class="num"><strong>Rp {{ number_format($trx['total_harga'] ?? 0, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="badge {{ ($trx['status'] ?? '') === 'selesai' ? 'badge-success' : 'badge-danger' }}">
                                {{ ucfirst($trx['status'] ?? '-') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; color: var(--text-muted);">Tidak ada data transaksi pada laporan ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
