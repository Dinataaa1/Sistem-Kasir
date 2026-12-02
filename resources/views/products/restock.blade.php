@extends('layouts.app')

@section('title', 'Restok Barang - Toko Sinar Baru')

@section('content')
    <div style="display: grid; grid-template-columns: 1fr 1.6fr; gap: 20px; align-items: start;">
        <div class="card">
            <h2 style="margin-top: 0;">Tambah Stok Masuk</h2>
            <form action="{{ route('products.restock.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="product_id">Pilih Produk</label>
                    <select id="product_id" name="product_id" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->kode_produk }} - {{ $product->nama_produk }} (Stok: {{ $product->stok }})
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jumlah">Jumlah Masuk</label>
                    <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', 10) }}" min="1" required>
                    @error('jumlah')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="keterangan">Keterangan / Supplier</label>
                    <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan') }}" placeholder="Contoh: Restok dari Supplier Jaya" required>
                    @error('keterangan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn">Simpan Stok Masuk</button>
            </form>
        </div>

        <div class="card">
            <div class="page-header">
                <h2>Riwayat Mutasi Stok</h2>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Daftar Produk</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Produk</th>
                        <th>Tipe</th>
                        <th class="num">Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mutations as $mut)
                        <tr>
                            <td>{{ $mut->created_at?->format('d/m/Y H:i') }}</td>
                            <td>{{ $mut->product->nama_produk ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $mut->tipe === 'masuk' ? 'badge-success' : 'badge-warning' }}">
                                    {{ ucfirst($mut->tipe) }}
                                </span>
                            </td>
                            <td class="num">{{ $mut->jumlah }}</td>
                            <td>{{ $mut->keterangan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #64748b;">Belum ada mutasi stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $mutations->links() }}
        </div>
    </div>
@endsection
