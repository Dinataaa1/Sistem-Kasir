@extends('layouts.app')

@section('title', 'Proses Retur - SinarPOS')
@section('page_title', 'Proses Retur Barang')

@section('content')
    <div class="card" style="max-width: 760px;">
        <div class="page-header">
            <h2>Proses Retur Barang &amp; Refund</h2>
            <a href="{{ route('returns.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <form method="GET" action="{{ route('returns.create') }}" class="filter-bar">
            <div style="flex: 1; min-width: 240px;">
                <label for="transaction_id">Pilih Invoice Transaksi (Selesai)</label>
                <select id="transaction_id" name="transaction_id" onchange="this.form.submit()">
                    <option value="">-- Pilih Transaksi --</option>
                    @foreach ($transactions as $trx)
                        <option value="{{ $trx->id }}" {{ request('transaction_id') == $trx->id ? 'selected' : '' }}>
                            {{ $trx->kode_transaksi }} - Rp {{ number_format($trx->total_harga, 0, ',', '.') }} ({{ $trx->tanggal_transaksi?->format('d/m/Y') }})
                        </option>
                    @endforeach
                </select>
            </div>
        </form>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        @if ($selectedTransaction)
            <form action="{{ route('returns.store') }}" method="POST">
                @csrf
                <input type="hidden" name="transaction_id" value="{{ $selectedTransaction->id }}">

                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="num">Qty Dibeli</th>
                            <th class="num">Harga Satuan</th>
                            <th style="width: 130px;">Qty Retur</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($selectedTransaction->items as $idx => $item)
                            <tr>
                                <td>{{ $item->product->nama_produk ?? '-' }}</td>
                                <td class="num">{{ $item->qty }}</td>
                                <td class="num">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                <td>
                                    <input type="hidden" name="items[{{ $idx }}][product_id]" value="{{ $item->product_id }}">
                                    <input type="number" name="items[{{ $idx }}][qty]" value="0" min="0" max="{{ $item->qty }}" required>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="form-group" style="margin-top: 14px;">
                    <label for="alasan">Alasan Retur</label>
                    <input type="text" id="alasan" name="alasan" value="{{ old('alasan') }}" placeholder="Contoh: Kemasan rusak / salah ukuran" required>
                </div>

                <button type="submit" class="btn">Simpan Retur &amp; Kembalikan Stok</button>
            </form>
        @endif
    </div>
@endsection
