@extends('layouts.app')

@section('title', 'Detail Pelanggan - Toko Sinar Baru')

@section('content')
    <div class="card">
        <div class="page-header">
            <h2>Detail Pelanggan: {{ $customer->nama }}</h2>
            <div style="display: flex; gap: 8px;">
                <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>

        <table style="margin-top: 0;">
            <tr>
                <th style="width: 180px;">Kode Pelanggan</th>
                <td><code>{{ $customer->kode_pelanggan }}</code></td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>{{ $customer->nama }}</td>
            </tr>
            <tr>
                <th>No. HP</th>
                <td>{{ $customer->no_hp ?? '-' }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $customer->email ?? '-' }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $customer->alamat ?? '-' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge {{ $customer->status === 'aktif' ? 'badge-success' : 'badge-muted' }}">
                        {{ ucfirst($customer->status) }}
                    </span>
                </td>
            </tr>
        </table>

        <h3 style="margin-top: 24px; margin-bottom: 8px;">Riwayat Transaksi Belanja</h3>
        <table>
            <thead>
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Item</th>
                    <th class="num">Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customer->transactions as $trx)
                    <tr>
                        <td><a href="{{ route('transactions.show', $trx->id) }}"><code>{{ $trx->kode_transaksi }}</code></a></td>
                        <td>{{ $trx->tanggal_transaksi?->format('d/m/Y H:i') }}</td>
                        <td>{{ $trx->user->name ?? '-' }}</td>
                        <td>
                            <ul style="margin: 0; padding-left: 18px;">
                                @foreach ($trx->items as $item)
                                    <li>{{ $item->product->nama_produk ?? '-' }} ({{ $item->qty }})</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="num">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $trx->status === 'selesai' ? 'badge-success' : 'badge-danger' }}">
                                {{ ucfirst($trx->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #64748b;">Pelanggan ini belum memiliki transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
