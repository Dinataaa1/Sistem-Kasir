@extends('layouts.app')

@section('title', 'Login - SinarPOS')

@section('content')
    <div class="card" style="padding: 28px 26px;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px;">
            <div class="brand-logo" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </div>
            <div>
                <div style="font-weight: 700; font-size: 16px; color: var(--text);">SinarPOS</div>
                <div style="font-size: 12px; color: var(--text-muted);">Toko Sinar Baru</div>
            </div>
        </div>

        <h2 style="margin: 0 0 4px; font-size: 18px;">Masuk ke Sistem</h2>
        <p style="margin: 0 0 18px; color: var(--text-muted); font-size: 13px;">Masukkan kredensial akun Admin atau Kasir.</p>

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@sinarbaru.id" required autofocus>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" id="remember" name="remember" style="width: auto; min-height: auto; margin: 0;">
                <label for="remember" style="margin: 0; font-weight: 400; color: var(--text-muted);">Ingat sesi saya</label>
            </div>

            <button type="submit" class="btn" style="width: 100%; height: 38px;">Masuk</button>
        </form>
    </div>
@endsection
