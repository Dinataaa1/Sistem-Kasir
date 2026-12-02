@extends('layouts.app')

@section('title', 'Kategori Barang - Toko Sinar Baru')

@section('content')
    <div class="card">
        <div class="page-header">
            <h2>Kategori Barang</h2>
            <a href="{{ route('categories.create') }}" class="btn">+ Tambah Kategori</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="num" style="width: 110px;">Jumlah Produk</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $index => $category)
                    <tr>
                        <td>{{ $categories->firstItem() + $index }}</td>
                        <td><strong>{{ $category->nama_kategori }}</strong></td>
                        <td>{{ $category->deskripsi ?? '-' }}</td>
                        <td class="num">{{ $category->products_count }}</td>
                        <td>
                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #64748b;">Belum ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $categories->links() }}
    </div>
@endsection
