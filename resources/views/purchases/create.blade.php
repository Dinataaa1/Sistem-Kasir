@extends('layouts.app')

@section('title', 'Catat Pembelian - SinarPOS')
@section('page_title', 'Pembelian Baru')

@section('content')
    <div class="card">
        <div class="page-header">
            <h2>Catat Pembelian Barang Masuk</h2>
            <a href="{{ route('purchases.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('purchases.store') }}" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <div class="form-group">
                    <label for="supplier_id">Supplier</label>
                    <select id="supplier_id" name="supplier_id" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $sup)
                            <option value="{{ $sup->id }}">{{ $sup->kode_supplier }} - {{ $sup->nama_supplier }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_pembelian">Tanggal Pembelian</label>
                    <input type="date" id="tanggal_pembelian" name="tanggal_pembelian" value="{{ old('tanggal_pembelian', now()->toDateString()) }}" required>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px;">
                <h3 style="margin: 0; font-size: 14.5px;">Daftar Barang Dibeli</h3>
                <button type="button" id="add-po-row" class="btn btn-sm btn-secondary">+ Tambah Baris</button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th style="width: 110px;">Qty</th>
                        <th style="width: 170px;">Harga Beli Satuan (Rp)</th>
                        <th style="width: 80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="po-items-body">
                    <tr class="po-row">
                        <td>
                            <select name="items[0][product_id]" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($products as $prod)
                                    <option value="{{ $prod->id }}">{{ $prod->kode_produk }} - {{ $prod->nama_produk }} (Stok: {{ $prod->stok }})</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="number" name="items[0][qty]" value="10" min="1" required></td>
                        <td><input type="number" name="items[0][harga_beli]" value="10000" min="0" required></td>
                        <td><button type="button" class="btn btn-sm btn-danger remove-po-row">Hapus</button></td>
                    </tr>
                </tbody>
            </table>

            <div class="form-group" style="margin-top: 14px;">
                <label for="catatan">Catatan (Opsional)</label>
                <input type="text" id="catatan" name="catatan" value="{{ old('catatan') }}" placeholder="Nomor faktur supplier atau catatan pengiriman">
            </div>

            <button type="submit" class="btn">Simpan Pembelian &amp; Tambah Stok</button>
        </form>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const tbody = document.getElementById('po-items-body');
    let idx = 1;
    document.getElementById('add-po-row').addEventListener('click', function () {
        const clone = tbody.querySelector('.po-row').cloneNode(true);
        clone.querySelector('select').name = `items[${idx}][product_id]`;
        clone.querySelector('select').selectedIndex = 0;
        const inputs = clone.querySelectorAll('input');
        inputs[0].name = `items[${idx}][qty]`;
        inputs[0].value = 10;
        inputs[1].name = `items[${idx}][harga_beli]`;
        inputs[1].value = 10000;
        tbody.appendChild(clone);
        idx++;
    });
    tbody.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-po-row') && tbody.querySelectorAll('.po-row').length > 1) {
            e.target.closest('.po-row').remove();
        }
    });
})();
</script>
@endpush
