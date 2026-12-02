@extends('layouts.app')

@section('title', 'Dashboard - Toko Sinar Baru')

@section('content')
    <div class="card">
        <div class="page-header">
            <div>
                <h2>Dashboard Ringkasan Toko</h2>
                <p style="margin: 4px 0 0; color: #64748b;">
                    Login sebagai <strong>{{ auth()->user()->name }}</strong> ({{ ucfirst(auth()->user()->role) }})
                </p>
            </div>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a href="{{ route('transactions.create') }}" class="btn">+ Transaksi Kasir</a>
                <a href="{{ route('transactions.report') }}" class="btn btn-secondary">Laporan Penjualan</a>
            </div>
        </div>

        @if ($apiError)
            <div class="alert alert-error">
                Gagal mengambil data dari server API internal (<code>{{ config('services.internal_api.base_url') }}/api/stats</code>). Pastikan server API kedua sedang berjalan.
            </div>
        @endif

        <div class="stats-grid">
            <div class="stat-card stat-card--accent">
                <div class="stat-number">{{ $stats['total_produk'] }}</div>
                <div class="stat-label">Total Jenis Produk</div>
            </div>
            <div class="stat-card stat-card--warning">
                <div class="stat-number">{{ $stats['stok_menipis'] }}</div>
                <div class="stat-label">Produk Stok Menipis (&le; 5)</div>
            </div>
            <div class="stat-card stat-card--info">
                <div class="stat-number">{{ $stats['total_pelanggan'] }}</div>
                <div class="stat-label">Pelanggan Terdaftar</div>
            </div>
            <div class="stat-card stat-card--accent">
                <div class="stat-number">{{ $stats['transaksi_selesai'] }}</div>
                <div class="stat-label">Transaksi Selesai</div>
            </div>
            <div class="stat-card stat-card--info">
                <div class="stat-number">Rp {{ number_format($stats['omzet_hari_ini'], 0, ',', '.') }}</div>
                <div class="stat-label">Omzet Hari Ini</div>
            </div>
            <div class="stat-card stat-card--accent">
                <div class="stat-number">Rp {{ number_format($stats['omzet_total'], 0, ',', '.') }}</div>
                <div class="stat-label">Total Omzet Keseluruhan</div>
            </div>
        </div>

        <p style="margin-top: 18px; margin-bottom: 0; font-size: 12px; color: #64748b;">
            Data statistik di atas diambil melalui Laravel HTTP Client dari endpoint <code>GET /api/stats</code>.
        </p>
    </div>
@endsection
