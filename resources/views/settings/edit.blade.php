@extends('layouts.app')

@section('title', 'Pengaturan Toko - SinarPOS')
@section('page_title', 'Pengaturan Toko')

@section('content')
    <div class="card" style="max-width: 640px;">
        <div class="page-header">
            <h2>Pengaturan Identitas Toko &amp; Struk</h2>
        </div>

        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_toko">Nama Toko</label>
                <input type="text" id="nama_toko" name="nama_toko" value="{{ old('nama_toko', $setting->nama_toko) }}" required>
                @error('nama_toko') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="alamat_toko">Alamat Toko</label>
                <input type="text" id="alamat_toko" name="alamat_toko" value="{{ old('alamat_toko', $setting->alamat_toko) }}">
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor Telepon</label>
                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $setting->no_hp) }}">
            </div>

            <div class="form-group">
                <label for="footer_struk">Ucapan / Footer Struk</label>
                <input type="text" id="footer_struk" name="footer_struk" value="{{ old('footer_struk', $setting->footer_struk) }}">
            </div>

            <button type="submit" class="btn">Simpan Pengaturan</button>
        </form>
    </div>
@endsection
