@extends('layouts.app')

@section('title', 'Shift Kasir - SinarPOS')
@section('page_title', 'Shift Kasir')

@section('content')
    <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 18px; align-items: start;">
        {{-- Panel Shift Aktif / Buka Shift --}}
        <div class="card">
            @if ($activeShift)
                <div class="section-head">
                    <h3>Shift Sedang Berjalan</h3>
                    <span class="badge badge-success">Buka</span>
                </div>

                <table style="margin-top: 0; margin-bottom: 14px;">
                    <tr>
                        <th>Waktu Mulai</th>
                        <td>{{ $activeShift->waktu_buka->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Modal Awal Kas</th>
                        <td class="num">Rp {{ number_format($activeShift->modal_awal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Penjualan Tunai</th>
                        <td class="num">Rp {{ number_format($activeShift->total_penjualan_tunai, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Penjualan Non-Tunai</th>
                        <td class="num">Rp {{ number_format($activeShift->total_penjualan_nontunai, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Kas Seharusnya</th>
                        <td class="num"><strong style="color: var(--blue);">Rp {{ number_format($activeShift->modal_awal + $activeShift->total_penjualan_tunai, 0, ',', '.') }}</strong></td>
                    </tr>
                </table>

                <form action="{{ route('shifts.close', $activeShift->id) }}" method="POST" onsubmit="return confirm('Tutup shift kasir sekarang?')">
                    @csrf
                    <div class="form-group">
                        <label for="kas_aktual">Uang Tunai Aktual di Laci (Rp)</label>
                        <input type="number" id="kas_aktual" name="kas_aktual" value="{{ old('kas_aktual', $activeShift->modal_awal + $activeShift->total_penjualan_tunai) }}" min="0" required>
                        @error('kas_aktual')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="catatan">Catatan Penutupan (Opsional)</label>
                        <textarea id="catatan" name="catatan" rows="2" placeholder="Misal: Kas sesuai / catatan selisih">{{ old('catatan') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-danger" style="width: 100%;">Tutup Shift &amp; Simpan Laporan</button>
                </form>
            @else
                <div class="section-head">
                    <h3>Buka Shift Kasir</h3>
                    <span class="badge badge-muted">Belum Aktif</span>
                </div>
                <p style="color: var(--text-muted); font-size: 13px; margin-top: 0;">
                    Masukkan modal awal uang tunai di laci kasir sebelum memulai transaksi.
                </p>

                <form action="{{ route('shifts.open') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="modal_awal">Modal Awal Kas (Rp)</label>
                        <input type="number" id="modal_awal" name="modal_awal" value="{{ old('modal_awal', 200000) }}" min="0" required>
                        @error('modal_awal')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="catatan_buka">Catatan (Opsional)</label>
                        <input type="text" id="catatan_buka" name="catatan" value="{{ old('catatan') }}" placeholder="Misal: Shift Pagi">
                    </div>

                    <button type="submit" class="btn" style="width: 100%;">Buka Shift Sekarang</button>
                </form>
            @endif
        </div>

        {{-- Riwayat Shift --}}
        <div class="card">
            <div class="section-head">
                <h3>Riwayat Shift Kasir</h3>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Kasir</th>
                        <th>Waktu</th>
                        <th class="num">Modal</th>
                        <th class="num">Tunai</th>
                        <th class="num">Selisih</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($shifts as $shift)
                        <tr>
                            <td><strong>{{ $shift->user->name ?? '-' }}</strong></td>
                            <td>
                                {{ $shift->waktu_buka->format('d/m H:i') }}
                                @if ($shift->waktu_tutup)
                                    <br><span style="font-size: 11.5px; color: var(--text-muted);">s/d {{ $shift->waktu_tutup->format('d/m H:i') }}</span>
                                @endif
                            </td>
                            <td class="num">Rp {{ number_format($shift->modal_awal, 0, ',', '.') }}</td>
                            <td class="num">Rp {{ number_format($shift->total_penjualan_tunai, 0, ',', '.') }}</td>
                            <td class="num">
                                @if ($shift->status === 'tutup')
                                    <span style="color: {{ $shift->selisih < 0 ? 'var(--danger)' : 'var(--success)' }}; font-weight: 600;">
                                        Rp {{ number_format($shift->selisih, 0, ',', '.') }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $shift->status === 'buka' ? 'badge-success' : 'badge-muted' }}">
                                    {{ ucfirst($shift->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-muted);">Belum ada riwayat shift.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $shifts->links() }}
        </div>
    </div>
@endsection
