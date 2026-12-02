@extends('layouts.app')

@section('title', 'Detail Pembelian ' . $purchase->kode_pembelian)
@section('page_title', 'Detail Pembelian')

@section('content')
    <div class="card" style="max-width: 780px;">
        <div class="page-header">
            <h2>Detail Pembelian: {{ $purchase->kode_pembelian }}</h2>
            <a href="{{ route('purchases.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <table style="margin-top: 0; margin-bottom: 16px;">
            <tr>
                <th style="width: 170px;">Supplier</th>
                <td>{{ $purchase->supplier->nama_supplier ?? '-' }}</td>
                <th style="width: 150px;">Tanggal</th>
                <td>{{ $purchase->tanggal_pembelian?->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Dicatat Oleh</th>
                <td>{{ $purchase->user->name ?? '-' }}</td>
                <th>Total Biaya</th>
                <td><strong>Rp {{ number_format($purchase->total_biaya, 0, ',', '.') }}</strong></td>
            </tr>
        </table>

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="num">Qty</th>
                    <th class="num">Harga Beli</th>
                    <th class="num">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchase->items as $item)
                    <tr>
                        <td>{{ $item->product->nama_produk ?? '-' }}</td>
                        <td class="num">{{ $item->qty }}</td>
                        <td class="num">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                        <td class="num">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
