@extends('layouts.app')

@section('title', 'Struk Transaksi ' . $transaction->kode_transaksi)

@section('content')
    <div class="card" style="max-width: 720px; margin: 0 auto;">
        <div class="page-header no-print">
            <h2>Detail Transaksi</h2>
            <div style="display: flex; gap: 8px;">
                <button type="button" class="btn" onclick="window.print()">Cetak Struk</button>
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>

        <div style="border-bottom: 1px dashed #cbd5e1; padding-bottom: 12px; margin-bottom: 14px;">
            <h3 style="margin: 0;">{{ $setting->nama_toko }}</h3>
            @if ($setting->alamat_toko || $setting->no_hp)
                <p style="margin: 2px 0 0; color: #64748b; font-size: 12px;">
                    {{ $setting->alamat_toko }} @if ($setting->no_hp) &middot; Telp: {{ $setting->no_hp }} @endif
                </p>
            @endif
            <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">
                Kode: <strong>{{ $transaction->kode_transaksi }}</strong> |
                Tanggal: {{ $transaction->tanggal_transaksi?->format('d/m/Y H:i') }}
            </p>
        </div>

        <table style="margin-top: 0; margin-bottom: 16px;">
            <tr>
                <th style="width: 170px;">Kasir</th>
                <td>{{ $transaction->user->name ?? '-' }}</td>
                <th style="width: 150px;">Pelanggan</th>
                <td>{{ $transaction->customer->nama ?? 'Pelanggan Umum' }}</td>
            </tr>
            <tr>
                <th>Metode Bayar</th>
                <td>{{ strtoupper($transaction->metode_pembayaran) }}</td>
                <th>Status</th>
                <td>
                    <span class="badge {{ $transaction->status === 'selesai' ? 'badge-success' : 'badge-danger' }}">
                        {{ ucfirst($transaction->status) }}
                    </span>
                </td>
            </tr>
        </table>

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="num">Harga</th>
                    <th class="num">Qty</th>
                    <th class="num">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaction->items as $item)
                    <tr>
                        <td>{{ $item->product->nama_produk ?? '-' }}</td>
                        <td class="num">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        <td class="num">{{ $item->qty }}</td>
                        <td class="num">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="num">Total Belanja</th>
                    <th class="num">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</th>
                </tr>
                <tr>
                    <td colspan="3" class="num">Bayar</td>
                    <td class="num">Rp {{ number_format($transaction->bayar, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="3" class="num">Kembalian</td>
                    <td class="num"><strong>Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</strong></td>
                </tr>
            </tfoot>
        </table>

        @if ($transaction->catatan)
            <p style="margin-top: 14px; font-size: 13px; color: #475569;">
                <strong>Catatan:</strong> {{ $transaction->catatan }}
            </p>
        @endif

        @if ($setting->footer_struk)
            <p style="margin-top: 18px; padding-top: 12px; border-top: 1px dashed #cbd5e1; text-align: center; font-size: 12.5px; color: #64748b;">
                {{ $setting->footer_struk }}
            </p>
        @endif
    </div>
@endsection
