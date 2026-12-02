@extends('layouts.app')

@section('title', 'Tambah Kategori - Toko Sinar Baru')

@section('content')
    <div class="card" style="max-width: 600px;">
        <div class="page-header">
            <h2>Tambah Kategori Barang</h2>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nama_kategori">Nama Kategori</label>
                <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" required>
                @error('nama_kategori')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn">Simpan Kategori</button>
        </form>
    </div>
@endsection
