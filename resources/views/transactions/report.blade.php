@extends('layouts.app')

@section('title', 'Laporan Penjualan - Toko Sinar Baru')

@section('content')
    <div class="card">
        <div class="page-header">
            <h2>Laporan Transaksi Penjualan</h2>
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Daftar Transaksi</a>
        </div>

        @if ($apiError)
            <div class="alert alert-error">
                Tidak dapat menghubungi server API internal (<code>{{ config('services.internal_api.base_url') }}/api/transactions</code>). Pastikan server API kedua sedang berjalan.
            </div>
        @endif

        <form method="GET" action="{{ route('transactions.report') }}" class="filter-bar">
            <div style="min-width: 180px;">
                <label for="status">Filter Status</label>
                <select id="status" name="status">
                    <option value="">Semua Status</option>
                    <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="dibatalkan" {{ $status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div style="min-width: 180px;">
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
                @if ($status || $metode)
                    <a href="{{ route('transactions.report') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        @php
            $totalOmzetLaporan = collect($transactions)
                ->where('status', 'selesai')
                ->sum('total_harga');
        @endphp

        <p style="color: #64748b; font-size: 13px;">
            Menampilkan <strong>{{ count($transactions) }}</strong> transaksi dari <code>GET /api/transactions</code>.
            Total omzet (status selesai): <strong>Rp {{ number_format($totalOmzetLaporan, 0, ',', '.') }}</strong>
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
                        <td>{{ strtoupper($trx['metode_pembayaran'] ?? '-') }}</td>
                        <td class="num"><strong>Rp {{ number_format($trx['total_harga'] ?? 0, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="badge {{ ($trx['status'] ?? '') === 'selesai' ? 'badge-success' : 'badge-danger' }}">
                                {{ ucfirst($trx['status'] ?? '-') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; color: #64748b;">Tidak ada data transaksi pada laporan ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
