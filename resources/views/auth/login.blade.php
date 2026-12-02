@extends('layouts.app')

@section('title', 'Login - Toko Sinar Baru')

@section('content')
    <div style="max-width: 420px; margin: 36px auto;">
        <div class="card">
            <h2 style="margin-top: 0; margin-bottom: 6px;">Masuk ke Sistem Kasir</h2>
            <p style="margin-top: 0; color: #64748b; font-size: 13px;">Gunakan akun Admin atau Kasir yang terdaftar.</p>

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" id="remember" name="remember" style="width: auto; margin: 0;">
                    <label for="remember" style="margin: 0; font-weight: normal;">Ingat saya</label>
                </div>

                <button type="submit" class="btn" style="width: 100%; padding: 9px;">Login</button>
            </form>
        </div>
    </div>
@endsection
