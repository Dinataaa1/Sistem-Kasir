@extends('layouts.app')

@section('title', 'Detail Produk - Toko Sinar Baru')

@section('content')
    <div class="card">
        <div class="page-header">
            <h2>Detail Produk: {{ $product->nama_produk }}</h2>
            <div style="display: flex; gap: 8px;">
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>
                @endif
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>

        <table style="margin-top: 0;">
            <tr>
                <th style="width: 200px;">Kode Produk</th>
                <td><code>{{ $product->kode_produk }}</code></td>
            </tr>
            <tr>
                <th>Nama Produk</th>
                <td>{{ $product->nama_produk }}</td>
            </tr>
            <tr>
                <th>Kategori</th>
                <td>{{ $product->category->nama_kategori ?? '-' }}</td>
            </tr>
            @if (auth()->user()->role === 'admin')
                <tr>
                    <th>Harga Beli</th>
                    <td>Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr>
                <th>Harga Jual</th>
                <td><strong>Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <th>Stok Tersedia</th>
                <td>{{ $product->stok }} {{ $product->satuan }}</td>
            </tr>
        </table>

        <h3 style="margin-top: 24px; margin-bottom: 8px;">Riwayat Mutasi Stok (15 Terakhir)</h3>
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Tipe</th>
                    <th class="num">Jumlah</th>
                    <th>Keterangan</th>
                    <th>Oleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($product->stockMutations as $mut)
                    <tr>
                        <td>{{ $mut->created_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge {{ $mut->tipe === 'masuk' ? 'badge-success' : 'badge-warning' }}">
                                {{ ucfirst($mut->tipe) }}
                            </span>
                        </td>
                        <td class="num">{{ $mut->jumlah }} {{ $product->satuan }}</td>
                        <td>{{ $mut->keterangan }}</td>
                        <td>{{ $mut->user->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #64748b;">Belum ada riwayat mutasi stok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
