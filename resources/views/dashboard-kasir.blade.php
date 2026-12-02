@extends('layouts.app')

@section('title', 'Dashboard Kasir - SinarPOS')
@section('page_title', 'Dashboard Kasir')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
        <div>
            <h2 style="margin: 0; font-size: 18px; font-weight: 600;">Halo, {{ auth()->user()->name }}</h2>
            <p style="margin: 2px 0 0; color: var(--text-muted); font-size: 13px;">
                Ringkasan penjualan pribadi dan status shift kasir Anda.
            </p>
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('shifts.index') }}" class="btn btn-secondary">Shift Kasir</a>
            <a href="{{ route('transactions.create') }}" class="btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span>Buka Kasir / POS</span>
            </a>
        </div>
    </div>

    @if ($apiError)
        <div class="alert alert-error">
            Tidak dapat terhubung ke server API internal (<code>{{ config('services.internal_api.base_url') }}/api/stats</code>).
        </div>
    @endif

    {{-- 4 KPI Pribadi Kasir --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-head">
                <span class="stat-label">Penjualan Saya Hari Ini</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </span>
            </div>
            <div class="stat-number">Rp {{ number_format($stats['omzet_hari_ini'], 0, ',', '.') }}</div>
            <div class="stat-sub">{{ $stats['transaksi_hari_ini'] }} transaksi berhasil hari ini</div>
        </div>

        <div class="stat-card">
            <div class="stat-head">
                <span class="stat-label">Total Transaksi Pribadi</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </span>
            </div>
            <div class="stat-number">{{ $stats['transaksi_selesai'] }}</div>
            <div class="stat-sub">{{ $stats['transaksi_batal'] }} dibatalkan &middot; Rp {{ number_format($stats['omzet_total'], 0, ',', '.') }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-head">
                <span class="stat-label">Status Shift Kasir</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </span>
            </div>
            @if (!empty($stats['active_shift']))
                <div class="stat-number" style="color: var(--success);">Shift Aktif</div>
                <div class="stat-sub">Mulai {{ $stats['active_shift']['waktu_buka'] }}</div>
            @else
                <div class="stat-number" style="color: var(--text-muted);">Belum Buka</div>
                <div class="stat-sub"><a href="{{ route('shifts.index') }}" style="color: var(--blue); text-decoration: none;">Buka shift sekarang &rarr;</a></div>
            @endif
        </div>

        <div class="stat-card">
            <div class="stat-head">
                <span class="stat-label">Modal Awal &amp; Kas</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/></svg>
                </span>
            </div>
            @if (!empty($stats['active_shift']))
                <div class="stat-number">Rp {{ number_format($stats['active_shift']['kas_seharusnya'], 0, ',', '.') }}</div>
                <div class="stat-sub">Modal awal Rp {{ number_format($stats['active_shift']['modal_awal'], 0, ',', '.') }}</div>
            @else
                <div class="stat-number">Rp 0</div>
                <div class="stat-sub">Tidak ada shift aktif</div>
            @endif
        </div>
    </div>

    {{-- 2-Column Content --}}
    <div class="dashboard-cols">
        <div class="card">
            <div class="section-head">
                <h3>Riwayat Transaksi Terbaru Saya</h3>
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
                            <td colspan="6" style="text-align: center; color: var(--text-muted);">Belum ada transaksi pribadi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card">
            <div class="section-head">
                <h3>Ringkasan Metode Pembayaran Saya</h3>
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
    </div>
@endsection
