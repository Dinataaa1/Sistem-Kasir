@extends('layouts.app')

@section('title', 'Transaksi Kasir Baru - Toko Sinar Baru')

@section('content')
    <div class="card">
        <div class="page-header">
            <h2>Buat Transaksi Penjualan</h2>
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('transactions.store') }}" method="POST" id="pos-form">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px;">
                <div class="form-group">
                    <label>Kasir Bertugas</label>
                    <div class="readonly">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</div>
                </div>

                <div class="form-group">
                    <label for="customer_id">Pelanggan (Opsional)</label>
                    <select id="customer_id" name="customer_id">
                        <option value="">Pelanggan Umum (Non-Member)</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->kode_pelanggan }} - {{ $customer->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="metode_pembayaran">Metode Pembayaran</label>
                    <select id="metode_pembayaran" name="metode_pembayaran" required>
                        <option value="tunai" {{ old('metode_pembayaran', 'tunai') === 'tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="qris" {{ old('metode_pembayaran') === 'qris' ? 'selected' : '' }}>QRIS</option>
                        <option value="transfer" {{ old('metode_pembayaran') === 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                    </select>
                </div>
            </div>

            <div style="margin-top: 10px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="margin: 0;">Daftar Barang Belanja</h3>
                    <button type="button" class="btn btn-sm" id="add-item-btn">+ Tambah Baris Barang</button>
                </div>

                <table id="items-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="num" style="width: 140px;">Harga Satuan</th>
                            <th style="width: 110px;">Jumlah</th>
                            <th class="num" style="width: 160px;">Subtotal</th>
                            <th style="width: 80px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="items-body">
                        <tr class="item-row">
                            <td>
                                <select name="items[0][product_id]" class="product-select" required>
                                    <option value="" data-price="0" data-stok="0">-- Pilih Produk --</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->harga_jual }}" data-stok="{{ $product->stok }}">
                                            {{ $product->kode_produk }} - {{ $product->nama_produk }} (Stok: {{ $product->stok }} {{ $product->satuan }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="num price-display">Rp 0</td>
                            <td>
                                <input type="number" name="items[0][qty]" class="qty-input" value="1" min="1" required>
                            </td>
                            <td class="num subtotal-display">Rp 0</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-danger remove-row-btn">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="display: grid; grid-template-columns: 1.3fr 1fr; gap: 20px; margin-top: 20px; align-items: start;">
                <div class="form-group">
                    <label for="catatan">Catatan Transaksi (Opsional)</label>
                    <textarea id="catatan" name="catatan" rows="3" placeholder="Misal: Pesanan dibungkus rapi">{{ old('catatan') }}</textarea>
                </div>

                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 16px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 16px;">
                        <span>Total Belanja:</span>
                        <strong id="grand-total-display">Rp 0</strong>
                    </div>

                    <div class="form-group" style="margin-bottom: 10px;">
                        <label for="bayar">Nominal Bayar (Rp)</label>
                        <input type="number" id="bayar" name="bayar" value="{{ old('bayar', 0) }}" min="0" required>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-bottom: 14px; font-size: 15px;">
                        <span>Kembalian:</span>
                        <strong id="change-display">Rp 0</strong>
                    </div>

                    <button type="submit" class="btn" style="width: 100%; padding: 10px;">Proses & Simpan Transaksi</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const tbody = document.getElementById('items-body');
            const addBtn = document.getElementById('add-item-btn');
            const bayarInput = document.getElementById('bayar');
            const grandTotalEl = document.getElementById('grand-total-display');
            const changeEl = document.getElementById('change-display');
            let rowIndex = 1;

            function formatRupiah(num) {
                return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
            }

            function recalculate() {
                let total = 0;
                tbody.querySelectorAll('.item-row').forEach(function (row) {
                    const select = row.querySelector('.product-select');
                    const qtyInput = row.querySelector('.qty-input');
                    const selectedOption = select.options[select.selectedIndex];
                    const price = parseInt(selectedOption.getAttribute('data-price') || '0', 10);
                    const stok = parseInt(selectedOption.getAttribute('data-stok') || '0', 10);

                    if (stok > 0) {
                        qtyInput.max = stok;
                    } else {
                        qtyInput.removeAttribute('max');
                    }

                    const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
                    const subtotal = price * qty;
                    total += subtotal;

                    row.querySelector('.price-display').textContent = formatRupiah(price);
                    row.querySelector('.subtotal-display').textContent = formatRupiah(subtotal);
                });

                grandTotalEl.textContent = formatRupiah(total);

                const bayar = parseInt(bayarInput.value || '0', 10);
                const change = bayar - total;
                changeEl.textContent = change >= 0 ? formatRupiah(change) : 'Kurang ' + formatRupiah(Math.abs(change));
                changeEl.style.color = change >= 0 ? '#065f46' : '#b91c1c';
            }

            addBtn.addEventListener('click', function () {
                const firstRow = tbody.querySelector('.item-row');
                const newRow = firstRow.cloneNode(true);

                const select = newRow.querySelector('.product-select');
                select.name = `items[${rowIndex}][product_id]`;
                select.selectedIndex = 0;

                const qty = newRow.querySelector('.qty-input');
                qty.name = `items[${rowIndex}][qty]`;
                qty.value = 1;

                newRow.querySelector('.price-display').textContent = 'Rp 0';
                newRow.querySelector('.subtotal-display').textContent = 'Rp 0';

                tbody.appendChild(newRow);
                rowIndex++;
                recalculate();
            });

            tbody.addEventListener('change', function (e) {
                if (e.target.classList.contains('product-select') || e.target.classList.contains('qty-input')) {
                    recalculate();
                }
            });

            tbody.addEventListener('input', function (e) {
                if (e.target.classList.contains('qty-input')) {
                    recalculate();
                }
            });

            tbody.addEventListener('click', function (e) {
                if (e.target.classList.contains('remove-row-btn')) {
                    if (tbody.querySelectorAll('.item-row').length > 1) {
                        e.target.closest('.item-row').remove();
                        recalculate();
                    }
                }
            });

            bayarInput.addEventListener('input', recalculate);
            recalculate();
        })();
    </script>
@endsection
