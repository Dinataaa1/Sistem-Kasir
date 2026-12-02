@extends('layouts.app')

@section('title', 'Dashboard - Toko Sinar Baru')

@section('content')
    <div class="card" style="margin-bottom: 18px;">
        <div class="page-header" style="margin-bottom: 0;">
            <div>
                <h2>Dashboard Ringkasan Toko</h2>
                <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">
                    {{ now()->translatedFormat('l, d F Y') }} &middot;
                    Login sebagai <strong>{{ auth()->user()->name }}</strong> ({{ ucfirst(auth()->user()->role) }})
                </p>
            </div>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a href="{{ route('transactions.create') }}" class="btn">+ Transaksi Baru</a>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('products.restock') }}" class="btn btn-secondary">Restok Barang</a>
                @endif
                <a href="{{ route('transactions.report') }}" class="btn btn-secondary">Laporan</a>
            </div>
        </div>
    </div>

    @if ($apiError)
        <div class="alert alert-error">
            Gagal mengambil data dari server API internal (<code>{{ config('services.internal_api.base_url') }}/api/stats</code>). Pastikan server API kedua sedang berjalan.
        </div>
    @endif

    {{-- KPI Cards --}}
    <div class="stats-grid" style="margin-top: 0;">
        <div class="stat-card stat-card--accent">
            <div class="stat-label">Omzet Hari Ini</div>
            <div class="stat-number">Rp {{ number_format($stats['omzet_hari_ini'], 0, ',', '.') }}</div>
            <div class="stat-sub">{{ $stats['transaksi_hari_ini'] }} transaksi selesai hari ini</div>
        </div>

        <div class="stat-card stat-card--info">
            <div class="stat-label">Total Omzet</div>
            <div class="stat-number">Rp {{ number_format($stats['omzet_total'], 0, ',', '.') }}</div>
            <div class="stat-sub">{{ $stats['transaksi_selesai'] }} selesai &middot; {{ $stats['transaksi_batal'] }} dibatalkan</div>
        </div>

        <div class="stat-card stat-card--warning">
            <div class="stat-label">Inventaris Produk</div>
            <div class="stat-number">{{ $stats['total_produk'] }}</div>
            <div class="stat-sub">
                @if ($stats['stok_menipis'] > 0)
                    <span style="color: #b45309; font-weight: 600;">{{ $stats['stok_menipis'] }} produk stok menipis (&le; 5)</span>
                @else
                    Semua stok dalam kondisi aman
                @endif
            </div>
        </div>

        <div class="stat-card stat-card--accent">
            <div class="stat-label">Pelanggan Terdaftar</div>
            <div class="stat-number">{{ $stats['total_pelanggan'] }}</div>
            <div class="stat-sub">Member aktif &amp; umum</div>
        </div>
    </div>

    {{-- 2-Column Operational Area --}}
    <div class="dashboard-cols">
        {{-- Transaksi Terakhir --}}
        <div class="card">
            <div class="section-head">
                <h3>Transaksi Terakhir</h3>
                <a href="{{ route('transactions.index') }}">Lihat semua &rarr;</a>
            </div>

            <table style="margin-top: 4px;">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th class="num">Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stats['transaksi_terbaru'] as $trx)
                        <tr>
                            <td>
                                <code>{{ $trx['kode_transaksi'] }}</code><br>
                                <small style="color: #64748b;">{{ $trx['tanggal_transaksi'] }}</small>
                            </td>
                            <td>{{ $trx['pelanggan'] }}</td>
                            <td>{{ strtoupper($trx['metode_pembayaran']) }}</td>
                            <td class="num"><strong>Rp {{ number_format($trx['total_harga'], 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="badge {{ $trx['status'] === 'selesai' ? 'badge-success' : 'badge-danger' }}">
                                    {{ ucfirst($trx['status']) }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('transactions.show', $trx['id']) }}" class="btn btn-sm btn-secondary">Struk</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #64748b;">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Kolom Kanan: Metode Pembayaran & Peringatan Stok --}}
        <div style="display: flex; flex-direction: column; gap: 18px;">
            <div class="card">
                <div class="section-head">
                    <h3>Omzet per Metode Pembayaran</h3>
                </div>

                @php
                    $totalAll = max(1, (int) $stats['omzet_total']);
                    $tunai = $stats['rincian_pembayaran']['tunai'] ?? ['total' => 0, 'jumlah' => 0];
                    $qris = $stats['rincian_pembayaran']['qris'] ?? ['total' => 0, 'jumlah' => 0];
                    $transfer = $stats['rincian_pembayaran']['transfer'] ?? ['total' => 0, 'jumlah' => 0];
                @endphp

                <div class="bar-row">
                    <div class="bar-meta">
                        <span>Tunai ({{ $tunai['jumlah'] }}x)</span>
                        <strong>Rp {{ number_format($tunai['total'], 0, ',', '.') }}</strong>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: {{ round(($tunai['total'] / $totalAll) * 100) }}%;"></div>
                    </div>
                </div>

                <div class="bar-row">
                    <div class="bar-meta">
                        <span>QRIS ({{ $qris['jumlah'] }}x)</span>
                        <strong>Rp {{ number_format($qris['total'], 0, ',', '.') }}</strong>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill bar-fill--qris" style="width: {{ round(($qris['total'] / $totalAll) * 100) }}%;"></div>
                    </div>
                </div>

                <div class="bar-row">
                    <div class="bar-meta">
                        <span>Transfer ({{ $transfer['jumlah'] }}x)</span>
                        <strong>Rp {{ number_format($transfer['total'], 0, ',', '.') }}</strong>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill bar-fill--transfer" style="width: {{ round(($transfer['total'] / $totalAll) * 100) }}%;"></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="section-head">
                    <h3>Peringatan Stok Menipis (&le; 5)</h3>
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('products.restock') }}">Restok &rarr;</a>
                    @else
                        <a href="{{ route('products.index') }}">Lihat produk &rarr;</a>
                    @endif
                </div>

                <table style="margin-top: 4px;">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="num">Sisa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stats['produk_stok_menipis'] as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('products.show', $item['id']) }}" style="color: #0f172a; text-decoration: none; font-weight: 600;">
                                        {{ $item['nama_produk'] }}
                                    </a><br>
                                    <small style="color: #64748b;">{{ $item['kode_produk'] }}</small>
                                </td>
                                <td>{{ $item['kategori'] }}</td>
                                <td class="num">
                                    <span class="badge {{ $item['stok'] <= 2 ? 'badge-danger' : 'badge-warning' }}">
                                        {{ $item['stok'] }} {{ $item['satuan'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; color: #64748b;">Semua stok produk aman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <p style="margin-top: 14px; font-size: 12px; color: #64748b;">
        Seluruh metrik, rincian pembayaran, transaksi terbaru, dan daftar stok menipis diambil via HTTP Client dari <code>GET /api/stats</code>.
    </p>
@endsection
