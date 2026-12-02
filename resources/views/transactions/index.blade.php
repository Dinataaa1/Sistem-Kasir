@extends('layouts.app')

@section('title', 'Daftar Transaksi - SinarPOS')
@section('page_title', 'Transaksi Penjualan')

@section('content')
    <div class="card">
        <div class="page-header">
            <h2>{{ auth()->user()->role === 'kasir' ? 'Riwayat Transaksi Saya' : 'Daftar Transaksi Penjualan' }}</h2>
            <a href="{{ route('transactions.create') }}" class="btn">+ Transaksi Baru</a>
        </div>

        <form method="GET" action="{{ route('transactions.index') }}" class="filter-bar">
            <div style="flex: 1; min-width: 200px;">
                <label for="search">Cari Kode Invoice</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Contoh: TRX-20261202">
            </div>
            <div style="min-width: 180px;">
                <label for="status">Filter Status</label>
                <select id="status" name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn">Cari</button>
                @if (request('status') || request('search'))
                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Kasir</th>
                    <th>Item</th>
                    <th>Metode</th>
                    <th class="num">Total</th>
                    <th>Status</th>
                    <th style="width: {{ auth()->user()->role === 'admin' ? '170px' : '90px' }};">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $trx)
                    <tr>
                        <td><code>{{ $trx->kode_transaksi }}</code></td>
                        <td>{{ $trx->tanggal_transaksi?->format('d/m/Y H:i') }}</td>
                        <td>{{ $trx->customer->nama ?? 'Pelanggan Umum' }}</td>
                        <td>{{ $trx->user->name ?? '-' }}</td>
                        <td>
                            <ul style="margin: 0; padding-left: 16px;">
                                @foreach ($trx->items as $item)
                                    <li>{{ $item->product->nama_produk ?? '-' }} &times; {{ $item->qty }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td><span class="badge badge-blue">{{ strtoupper($trx->metode_pembayaran) }}</span></td>
                        <td class="num"><strong>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="badge {{ $trx->status === 'selesai' ? 'badge-success' : 'badge-danger' }}">
                                {{ ucfirst($trx->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-sm btn-secondary">Struk</a>
                            @if (auth()->user()->role === 'admin' && $trx->status === 'selesai')
                                <form action="{{ route('transactions.batal', $trx->id) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan transaksi ini? Stok barang akan dikembalikan.')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-danger">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; color: var(--text-muted);">Belum ada transaksi penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $transactions->links() }}
    </div>
@endsection
