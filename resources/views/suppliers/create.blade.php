@extends('layouts.app')

@section('title', 'Tambah Supplier - SinarPOS')
@section('page_title', 'Tambah Supplier')

@section('content')
    <div class="card" style="max-width: 600px;">
        <div class="page-header">
            <h2>Tambah Supplier Baru</h2>
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <form action="{{ route('suppliers.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="kode_supplier">Kode Supplier</label>
                <input type="text" id="kode_supplier" name="kode_supplier" value="{{ old('kode_supplier') }}" placeholder="Contoh: SUP-001" required>
                @error('kode_supplier') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="nama_supplier">Nama Supplier</label>
                <input type="text" id="nama_supplier" name="nama_supplier" value="{{ old('nama_supplier') }}" required>
                @error('nama_supplier') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="no_hp">No. HP</label>
                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}">
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2">{{ old('alamat') }}</textarea>
            </div>
            <button type="submit" class="btn">Simpan Supplier</button>
        </form>
    </div>
@endsection
