@extends('layouts.app')

@section('title', 'Dashboard - SinarPOS')
@section('page_title', 'Dashboard')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
        <div>
            <h2 style="margin: 0; font-size: 18px; font-weight: 600;">Ringkasan Toko</h2>
            <p style="margin: 2px 0 0; color: var(--text-muted); font-size: 13px;">
                Pantau performa penjualan harian dan kondisi stok secara ringkas.
            </p>
        </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <form method="GET" action="{{ route('dashboard') }}" style="display: flex; gap: 6px; align-items: center;">
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" style="min-height: 36px; padding: 5px 8px; border: 1px solid var(--border); border-radius: 6px; font-size: 12.5px;">
                <span style="color: var(--text-muted);">-</span>
                <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" style="min-height: 36px; padding: 5px 8px; border: 1px solid var(--border); border-radius: 6px; font-size: 12.5px;">
                <button type="submit" class="btn btn-secondary">Filter</button>
                @if (request('tanggal_mulai') || request('tanggal_selesai'))
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('transactions.report') }}" class="btn btn-secondary">Laporan</a>
            <a href="{{ route('transactions.create') }}" class="btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span>Buka Kasir</span>
            </a>
        </div>
    </div>

    @if ($apiError)
        <div class="alert alert-error">
            Tidak dapat terhubung ke server API internal (<code>{{ config('services.internal_api.base_url') }}/api/stats</code>). Pastikan server port 8011 sedang aktif.
        </div>
    @endif

    {{-- 4 KPI Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-head">
                <span class="stat-label">Penjualan Hari Ini</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </span>
            </div>
            <div class="stat-number">Rp {{ number_format($stats['omzet_hari_ini'], 0, ',', '.') }}</div>
            <div class="stat-sub">{{ $stats['transaksi_hari_ini'] }} transaksi selesai hari ini</div>
        </div>

        <div class="stat-card">
            <div class="stat-head">
                <span class="stat-label">Total Pendapatan</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                </span>
            </div>
            <div class="stat-number">Rp {{ number_format($stats['omzet_total'], 0, ',', '.') }}</div>
            <div class="stat-sub">{{ $stats['transaksi_selesai'] }} selesai &middot; {{ $stats['transaksi_batal'] }} batal</div>
        </div>

        <div class="stat-card">
            <div class="stat-head">
                <span class="stat-label">Total Produk</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                </span>
            </div>
            <div class="stat-number">{{ $stats['total_produk'] }}</div>
            <div class="stat-sub">
                @if ($stats['stok_menipis'] > 0)
                    <span style="color: #B47818; font-weight: 600;">{{ $stats['stok_menipis'] }} produk hampir habis</span>
                @else
                    Semua stok aman
                @endif
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-head">
                <span class="stat-label">Pelanggan</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </span>
            </div>
            <div class="stat-number">{{ $stats['total_pelanggan'] }}</div>
            <div class="stat-sub">Member terdaftar di toko</div>
        </div>
    </div>

    {{-- 2-Column Main Content --}}
    <div class="dashboard-cols">
        <div style="display: flex; flex-direction: column; gap: 16px;">
            {{-- Grafik Penjualan 7 Hari Terakhir --}}
            <div class="card">
                <div class="section-head">
                    <h3>Grafik Penjualan 7 Hari Terakhir</h3>
                    <span style="font-size: 12px; color: var(--text-muted);">Dalam Rupiah</span>
                </div>

                @php
                    $hariList = $stats['penjualan_7_hari'] ?? [];
                    $maxDaily = max(1, collect($hariList)->max('total') ?? 1);
                @endphp

                <div class="chart-bars">
                    @foreach ($hariList as $day)
                        @php
                            $pct = $day['total'] > 0 ? max(8, round(($day['total'] / $maxDaily) * 100)) : 3;
                        @endphp
                        <div class="chart-col" title="{{ $day['tanggal'] }}: Rp {{ number_format($day['total'], 0, ',', '.') }}">
                            <div class="chart-bar-wrap">
                                <div class="chart-bar {{ $day['total'] == 0 ? 'empty' : '' }}" style="height: {{ $pct }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="chart-labels">
                    @foreach ($hariList as $day)
                        <div class="chart-label-item">{{ $day['tanggal'] }}</div>
                    @endforeach
                </div>
            </div>

            {{-- Transaksi Terbaru --}}
            <div class="card">
                <div class="section-head">
                    <h3>Transaksi Terbaru</h3>
                    <a href="{{ route('transactions.index') }}">Lihat semua &rarr;</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Invoice</th>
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
                                    <span style="font-weight: 600;">{{ $trx['kode_transaksi'] }}</span><br>
                                    <span style="font-size: 11.5px; color: var(--text-muted);">{{ $trx['tanggal_transaksi'] }}</span>
                                </td>
                                <td>{{ $trx['pelanggan'] }}</td>
                                <td><span class="badge badge-blue">{{ strtoupper($trx['metode_pembayaran']) }}</span></td>
                                <td class="num"><strong>Rp {{ number_format($trx['total_harga'], 0, ',', '.') }}</strong></td>
                                <td>
                                    <span class="badge {{ $trx['status'] === 'selesai' ? 'badge-success' : 'badge-danger' }}">
                                        {{ ucfirst($trx['status']) }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('transactions.show', $trx['id']) }}" class="btn btn-secondary btn-sm">Struk</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; color: var(--text-muted);">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kolom Kanan --}}
        <div style="display: flex; flex-direction: column; gap: 16px;">
            <div class="card">
                <div class="section-head">
                    <h3>Metode Pembayaran</h3>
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
                        <a href="{{ route('products.index') }}">Produk &rarr;</a>
                    @endif
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="num">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stats['produk_stok_menipis'] as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('products.show', $item['id']) }}" style="color: var(--text); text-decoration: none; font-weight: 500;">
                                        {{ $item['nama_produk'] }}
                                    </a><br>
                                    <span style="font-size: 11.5px; color: var(--text-muted);">{{ $item['kode_produk'] }} &middot; {{ $item['kategori'] }}</span>
                                </td>
                                <td class="num">
                                    <span class="badge {{ $item['stok'] <= 2 ? 'badge-danger' : 'badge-warning' }}">
                                        {{ $item['stok'] }} {{ $item['satuan'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" style="text-align: center; color: var(--text-muted);">Semua stok produk aman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <p style="margin-top: 14px; font-size: 12px; color: var(--text-muted);">
        Sumber data: REST API internal <code>GET /api/stats</code> melalui Laravel HTTP Client.
    </p>
@endsection
