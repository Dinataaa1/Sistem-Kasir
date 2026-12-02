@extends('layouts.app')

@section('title', 'Edit Pengguna - SinarPOS')
@section('page_title', 'Edit Pengguna')

@section('content')
    <div class="card" style="max-width: 560px;">
        <div class="page-header">
            <h2>Edit Akun: {{ $user->name }}</h2>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="kasir" {{ old('role', $user->role) === 'kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label for="password">Reset Password Baru (Kosongkan jika tidak diubah)</label>
                <input type="password" id="password" name="password">
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation">
            </div>
            <button type="submit" class="btn">Perbarui Akun</button>
        </form>
    </div>
@endsection
