@extends('layouts.app')

@section('title', 'Retur Barang - SinarPOS')
@section('page_title', 'Retur Barang')

@section('content')
    <div class="card">
        <div class="page-header">
            <h2>Riwayat Retur Barang</h2>
            <a href="{{ route('returns.create') }}" class="btn">+ Proses Retur</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Kode Retur</th>
                    <th>Tanggal</th>
                    <th>Invoice Asal</th>
                    <th>Diproses Oleh</th>
                    <th>Item Retur</th>
                    <th>Alasan</th>
                    <th class="num">Total Refund</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($returns as $ret)
                    <tr>
                        <td><code>{{ $ret->kode_retur }}</code></td>
                        <td>{{ $ret->tanggal_retur?->format('d/m/Y H:i') }}</td>
                        <td><a href="{{ route('transactions.show', $ret->transaction_id) }}"><code>{{ $ret->transaction->kode_transaksi ?? '-' }}</code></a></td>
                        <td>{{ $ret->user->name ?? '-' }}</td>
                        <td>
                            <ul style="margin: 0; padding-left: 16px;">
                                @foreach ($ret->items as $item)
                                    <li>{{ $item->product->nama_produk ?? '-' }} &times; {{ $item->qty }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>{{ $ret->alasan }}</td>
                        <td class="num"><strong>Rp {{ number_format($ret->total_refund, 0, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted);">Belum ada riwayat retur barang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $returns->links() }}
    </div>
@endsection
