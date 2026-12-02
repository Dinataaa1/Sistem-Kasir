@extends('layouts.app')

@section('title', 'Pembelian Barang - SinarPOS')
@section('page_title', 'Pembelian Barang')

@section('content')
    <div class="card">
        <div class="page-header">
            <h2>Daftar Pembelian dari Supplier</h2>
            <a href="{{ route('purchases.create') }}" class="btn">+ Catat Pembelian</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>Dicatat Oleh</th>
                    <th>Item</th>
                    <th class="num">Total Biaya</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($purchases as $purchase)
                    <tr>
                        <td><code>{{ $purchase->kode_pembelian }}</code></td>
                        <td>{{ $purchase->tanggal_pembelian?->format('d/m/Y') }}</td>
                        <td><strong>{{ $purchase->supplier->nama_supplier ?? '-' }}</strong></td>
                        <td>{{ $purchase->user->name ?? '-' }}</td>
                        <td>{{ $purchase->items->count() }} jenis barang</td>
                        <td class="num"><strong>Rp {{ number_format($purchase->total_biaya, 0, ',', '.') }}</strong></td>
                        <td style="text-align: right;">
                            <a href="{{ route('purchases.show', $purchase->id) }}" class="btn btn-sm btn-secondary">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted);">Belum ada data pembelian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $purchases->links() }}
    </div>
@endsection
