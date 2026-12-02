@extends('layouts.app')

@section('title', 'Daftar Produk - SinarPOS')
@section('page_title', 'Produk')

@section('content')
    <div class="card">
        <div class="page-header">
            <h2>Daftar Produk</h2>
            @if (auth()->user()->role === 'admin')
                <div style="display: flex; gap: 8px;">
                    <a href="{{ route('products.restock') }}" class="btn btn-secondary">Restok Barang</a>
                    <a href="{{ route('products.create') }}" class="btn">+ Tambah Produk</a>
                </div>
            @endif
        </div>

        <form method="GET" action="{{ route('products.index') }}" class="filter-bar">
            <div style="flex: 2; min-width: 200px;">
                <label for="search">Cari Produk (Nama / Kode)</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Contoh: PRD-0001 atau Beras">
            </div>
            <div style="flex: 1; min-width: 180px;">
                <label for="category_id">Filter Kategori</label>
                <select id="category_id" name="category_id">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="btn">Cari</button>
                @if (request('search') || request('category_id'))
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    @if (auth()->user()->role === 'admin')
                        <th class="num">Harga Beli</th>
                    @endif
                    <th class="num">Harga Jual</th>
                    @if (auth()->user()->role === 'admin')
                        <th class="num">Laba/Unit</th>
                    @endif
                    <th class="num">Stok</th>
                    <th style="width: {{ auth()->user()->role === 'admin' ? '190px' : '90px' }};">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td><code>{{ $product->kode_produk }}</code></td>
                        <td><strong>{{ $product->nama_produk }}</strong></td>
                        <td>{{ $product->category->nama_kategori ?? '-' }}</td>
                        @if (auth()->user()->role === 'admin')
                            <td class="num">Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</td>
                        @endif
                        <td class="num">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                        @if (auth()->user()->role === 'admin')
                            <td class="num" style="color: var(--success);">Rp {{ number_format($product->harga_jual - $product->harga_beli, 0, ',', '.') }}</td>
                        @endif
                        <td class="num">
                            @if ($product->stok <= 5)
                                <span class="badge badge-danger">{{ $product->stok }} {{ $product->satuan }}</span>
                            @else
                                <span class="badge badge-success">{{ $product->stok }} {{ $product->satuan }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-secondary">Detail</a>
                            @if (auth()->user()->role === 'admin')
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? 8 : 6 }}" style="text-align: center; color: var(--text-muted);">Tidak ada produk yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $products->links() }}
    </div>
@endsection
