@extends('layouts.app')

@section('title', 'Edit Pelanggan - Toko Sinar Baru')

@section('content')
    <div class="card" style="max-width: 600px;">
        <div class="page-header">
            <h2>Edit Pelanggan</h2>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <form action="{{ route('customers.update', $customer->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="kode_pelanggan">Kode Pelanggan</label>
                <input type="text" id="kode_pelanggan" name="kode_pelanggan" value="{{ old('kode_pelanggan', $customer->kode_pelanggan) }}" required>
                @error('kode_pelanggan')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $customer->nama) }}" required>
                @error('nama')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="no_hp">No. HP</label>
                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $customer->no_hp) }}">
                @error('no_hp')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $customer->email) }}">
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2">{{ old('alamat', $customer->alamat) }}</textarea>
                @error('alamat')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="aktif" {{ old('status', $customer->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status', $customer->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn">Perbarui Pelanggan</button>
        </form>
    </div>
@endsection
