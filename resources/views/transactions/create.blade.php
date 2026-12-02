@extends('layouts.app')

@section('title', 'Kasir / POS - SinarPOS')
@section('page_title', 'Transaksi Baru (POS)')

@push('styles')
<style>
    .pos-layout {
        display: grid;
        grid-template-columns: 1.55fr 1fr;
        gap: 18px;
        align-items: start;
    }
    .pos-search-box {
        position: relative;
        margin-bottom: 12px;
    }
    .pos-search-box svg {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        pointer-events: none;
    }
    .pos-search-box input {
        padding-left: 36px;
        height: 40px;
        background: var(--surface);
    }
    .cat-pills {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .cat-pill {
        padding: 6px 13px;
        border-radius: 999px;
        border: 1px solid var(--border);
        background: var(--surface);
        color: var(--text);
        font-size: 12.5px;
        font-weight: 500;
        cursor: pointer;
        font-family: inherit;
    }
    .cat-pill:hover { border-color: var(--blue); color: var(--blue); }
    .cat-pill.active {
        background: var(--blue);
        border-color: var(--blue);
        color: #fff;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(185px, 1fr));
        gap: 12px;
    }
    .prod-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 13px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 10px;
        cursor: pointer;
        transition: border-color 0.12s ease, box-shadow 0.12s ease;
        box-shadow: var(--shadow);
    }
    .prod-card:hover {
        border-color: var(--blue);
        box-shadow: 0 2px 6px rgba(49, 130, 206, 0.10);
    }
    .prod-cat { font-size: 11px; color: var(--text-muted); }
    .prod-name {
        font-weight: 600;
        font-size: 13.5px;
        color: var(--text);
        margin: 2px 0;
        line-height: 1.3;
    }
    .prod-sku { font-size: 11.5px; color: var(--text-muted); }
    .prod-bottom {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 8px;
        padding-top: 6px;
        border-top: 1px solid #F1F5F9;
    }
    .prod-price {
        font-weight: 700;
        font-size: 14px;
        color: var(--blue);
        font-variant-numeric: tabular-nums;
    }
    .prod-add-btn {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: 1px solid var(--border);
        background: var(--blue-light);
        color: var(--blue);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
    }
    .prod-card:hover .prod-add-btn {
        background: var(--blue);
        border-color: var(--blue);
        color: #fff;
    }

    /* Right Cart Panel */
    .cart-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        position: sticky;
        top: 16px;
        overflow: hidden;
    }
    .cart-section {
        padding: 14px 16px;
        border-bottom: 1px solid var(--border);
    }
    .cart-section:last-child { border-bottom: none; }
    .cart-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 10px;
    }
    .cart-list {
        max-height: 280px;
        overflow-y: auto;
    }
    .cart-empty {
        text-align: center;
        padding: 26px 12px;
        color: var(--text-muted);
        font-size: 13px;
    }
    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 9px 0;
        border-bottom: 1px solid #F1F5F9;
    }
    .cart-item:last-child { border-bottom: none; }
    .cart-item-info { min-width: 0; flex: 1; }
    .cart-item-name {
        font-weight: 600;
        font-size: 13px;
        color: var(--text);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .cart-item-sub { font-size: 11.5px; color: var(--text-muted); }
    .qty-stepper {
        display: inline-flex;
        align-items: center;
        border: 1px solid var(--border);
        border-radius: 6px;
        overflow: hidden;
    }
    .qty-stepper button {
        width: 26px;
        height: 26px;
        border: none;
        background: var(--bg);
        color: var(--text);
        cursor: pointer;
        font-weight: 600;
    }
    .qty-stepper button:hover { background: var(--blue-light); color: var(--blue); }
    .qty-stepper span {
        min-width: 26px;
        text-align: center;
        font-size: 12.5px;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }
    .cart-remove {
        background: transparent;
        border: none;
        color: var(--danger);
        cursor: pointer;
        padding: 4px;
        display: flex;
        align-items: center;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 6px;
    }
    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 16px;
        font-weight: 700;
        color: var(--text);
        padding-top: 8px;
        margin-top: 8px;
        border-top: 1px solid var(--border);
    }
    .summary-total strong {
        color: var(--blue);
        font-size: 19px;
        font-variant-numeric: tabular-nums;
    }
    .pay-methods {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        margin: 10px 0 12px;
    }
    .pay-method-btn {
        height: 34px;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: var(--surface);
        color: var(--text);
        font-size: 12.5px;
        font-weight: 500;
        cursor: pointer;
        font-family: inherit;
    }
    .pay-method-btn.active {
        background: var(--blue-light);
        border-color: var(--blue);
        color: var(--blue);
        font-weight: 600;
    }
    .quick-cash {
        display: flex;
        gap: 6px;
        margin-top: 6px;
        flex-wrap: wrap;
    }
    .quick-cash button {
        padding: 3px 9px;
        font-size: 11.5px;
        border-radius: 5px;
        border: 1px solid var(--border);
        background: var(--bg);
        color: var(--text);
        cursor: pointer;
        font-family: inherit;
    }
    .quick-cash button:hover { border-color: var(--blue); color: var(--blue); }

    @media (max-width: 960px) {
        .pos-layout { grid-template-columns: 1fr; }
        .cart-panel { position: static; }
    }
</style>
@endpush

@section('content')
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
        <div id="hidden-items-container"></div>

        <div class="pos-layout">
            {{-- AREA KIRI: Katalog Produk --}}
            <div>
                <div class="pos-search-box">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" id="catalog-search" placeholder="Cari produk berdasarkan nama atau kode SKU...">
                </div>

                <div class="cat-pills" id="cat-pills">
                    <button type="button" class="cat-pill active" data-category="all">Semua Produk</button>
                    @foreach ($categories as $cat)
                        <button type="button" class="cat-pill" data-category="{{ $cat->id }}">{{ $cat->nama_kategori }}</button>
                    @endforeach
                </div>

                <div class="product-grid" id="product-grid">
                    @foreach ($products as $product)
                        <div class="prod-card"
                             data-id="{{ $product->id }}"
                             data-name="{{ $product->nama_produk }}"
                             data-sku="{{ $product->kode_produk }}"
                             data-price="{{ $product->harga_jual }}"
                             data-stok="{{ $product->stok }}"
                             data-satuan="{{ $product->satuan }}"
                             data-category="{{ $product->category_id }}">
                            <div>
                                <div class="prod-cat">{{ $product->category->nama_kategori ?? 'Umum' }}</div>
                                <div class="prod-name">{{ $product->nama_produk }}</div>
                                <div class="prod-sku">SKU: {{ $product->kode_produk }}</div>
                            </div>
                            <div>
                                <div style="margin-bottom: 8px;">
                                    <span class="badge {{ $product->stok <= 5 ? 'badge-warning' : 'badge-success' }}">
                                        Stok: {{ $product->stok }} {{ $product->satuan }}
                                    </span>
                                </div>
                                <div class="prod-bottom">
                                    <span class="prod-price">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</span>
                                    <button type="button" class="prod-add-btn" title="Tambah ke keranjang">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- AREA KANAN: Keranjang & Pembayaran --}}
            <div class="cart-panel">
                <div class="cart-section">
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label for="customer_id">Pelanggan</label>
                        <select id="customer_id" name="customer_id">
                            <option value="">Pelanggan Umum (Walk-in)</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->kode_pelanggan }} - {{ $customer->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div style="font-size: 12px; color: var(--text-muted);">
                        Kasir: <strong style="color: var(--text);">{{ auth()->user()->name }}</strong>
                    </div>
                </div>

                <div class="cart-section">
                    <div class="cart-title">
                        <span>Keranjang Belanja (<span id="cart-count">0</span>)</span>
                        <button type="button" id="clear-cart-btn" class="btn btn-secondary btn-sm">Kosongkan</button>
                    </div>

                    <div class="cart-list" id="cart-list">
                        <div class="cart-empty">Pilih produk di sebelah kiri untuk memulai transaksi.</div>
                    </div>
                </div>

                <div class="cart-section">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="subtotal-display">Rp 0</span>
                    </div>
                    <div class="summary-total">
                        <span>Total</span>
                        <strong id="grand-total-display">Rp 0</strong>
                    </div>

                    <input type="hidden" name="metode_pembayaran" id="metode_pembayaran" value="{{ old('metode_pembayaran', 'tunai') }}">
                    <div class="pay-methods" id="pay-methods">
                        <button type="button" class="pay-method-btn active" data-method="tunai">Tunai</button>
                        <button type="button" class="pay-method-btn" data-method="qris">QRIS</button>
                        <button type="button" class="pay-method-btn" data-method="transfer">Transfer</button>
                    </div>

                    <div class="form-group" style="margin-bottom: 10px;">
                        <label for="bayar">Nominal Diterima (Rp)</label>
                        <input type="number" id="bayar" name="bayar" value="{{ old('bayar', 0) }}" min="0" required>
                        <div class="quick-cash">
                            <button type="button" id="exact-cash-btn">Uang Pas</button>
                            <button type="button" data-cash="50000">50.000</button>
                            <button type="button" data-cash="100000">100.000</button>
                        </div>
                    </div>

                    <div class="summary-row" style="margin-bottom: 12px;">
                        <span>Kembalian</span>
                        <strong id="change-display" style="color: var(--success);">Rp 0</strong>
                    </div>

                    <div class="form-group" style="margin-bottom: 12px;">
                        <input type="text" id="catatan" name="catatan" value="{{ old('catatan') }}" placeholder="Catatan transaksi (opsional)">
                    </div>

                    <button type="submit" id="checkout-btn" class="btn" style="width: 100%; height: 40px; font-size: 14px;" disabled>
                        Proses Pembayaran
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
(function () {
    const cart = new Map();
    const grid = document.getElementById('product-grid');
    const searchInput = document.getElementById('catalog-search');
    const catPills = document.getElementById('cat-pills');
    const cartList = document.getElementById('cart-list');
    const cartCountEl = document.getElementById('cart-count');
    const subtotalEl = document.getElementById('subtotal-display');
    const grandTotalEl = document.getElementById('grand-total-display');
    const changeEl = document.getElementById('change-display');
    const bayarInput = document.getElementById('bayar');
    const hiddenContainer = document.getElementById('hidden-items-container');
    const checkoutBtn = document.getElementById('checkout-btn');
    const clearBtn = document.getElementById('clear-cart-btn');
    const metodeInput = document.getElementById('metode_pembayaran');
    const payMethods = document.getElementById('pay-methods');
    const form = document.getElementById('pos-form');

    let activeCategory = 'all';
    let currentTotal = 0;

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function filterCatalog() {
        const q = searchInput.value.trim().toLowerCase();
        grid.querySelectorAll('.prod-card').forEach(function (card) {
            const name = card.dataset.name.toLowerCase();
            const sku = card.dataset.sku.toLowerCase();
            const cat = card.dataset.category;
            const matchSearch = !q || name.includes(q) || sku.includes(q);
            const matchCat = activeCategory === 'all' || cat === activeCategory;
            card.style.display = (matchSearch && matchCat) ? 'flex' : 'none';
        });
    }

    function renderCart() {
        hiddenContainer.innerHTML = '';
        if (cart.size === 0) {
            cartList.innerHTML = '<div class="cart-empty">Pilih produk di sebelah kiri untuk memulai transaksi.</div>';
            cartCountEl.textContent = '0';
            currentTotal = 0;
            updateTotals();
            return;
        }

        let html = '';
        let totalQty = 0;
        let totalAmount = 0;
        let idx = 0;

        cart.forEach(function (item) {
            const sub = item.price * item.qty;
            totalQty += item.qty;
            totalAmount += sub;

            html += `
                <div class="cart-item" data-id="${item.id}">
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-sub">${formatRupiah(item.price)} &times; ${item.qty} = <strong>${formatRupiah(sub)}</strong></div>
                    </div>
                    <div class="qty-stepper">
                        <button type="button" class="step-dec">-</button>
                        <span>${item.qty}</span>
                        <button type="button" class="step-inc">+</button>
                    </div>
                    <button type="button" class="cart-remove" title="Hapus">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                    </button>
                </div>
            `;

            hiddenContainer.innerHTML += `
                <input type="hidden" name="items[${idx}][product_id]" value="${item.id}">
                <input type="hidden" name="items[${idx}][qty]" value="${item.qty}">
            `;
            idx++;
        });

        cartList.innerHTML = html;
        cartCountEl.textContent = String(totalQty);
        currentTotal = totalAmount;
        updateTotals();
    }

    function updateTotals() {
        subtotalEl.textContent = formatRupiah(currentTotal);
        grandTotalEl.textContent = formatRupiah(currentTotal);

        const bayar = parseInt(bayarInput.value || '0', 10);
        const diff = bayar - currentTotal;

        if (currentTotal === 0) {
            changeEl.textContent = 'Rp 0';
            changeEl.style.color = 'var(--text-muted)';
            checkoutBtn.disabled = true;
            return;
        }

        if (diff >= 0) {
            changeEl.textContent = formatRupiah(diff);
            changeEl.style.color = 'var(--success)';
            checkoutBtn.disabled = false;
        } else {
            changeEl.textContent = 'Kurang ' + formatRupiah(Math.abs(diff));
            changeEl.style.color = 'var(--danger)';
            checkoutBtn.disabled = true;
        }
    }

    grid.addEventListener('click', function (e) {
        const card = e.target.closest('.prod-card');
        if (!card) return;

        const id = card.dataset.id;
        const stok = parseInt(card.dataset.stok, 10);
        const existing = cart.get(id);

        if (existing) {
            if (existing.qty < stok) {
                existing.qty += 1;
            }
        } else if (stok > 0) {
            cart.set(id, {
                id: id,
                name: card.dataset.name,
                price: parseInt(card.dataset.price, 10),
                stok: stok,
                qty: 1
            });
        }
        renderCart();
    });

    cartList.addEventListener('click', function (e) {
        const row = e.target.closest('.cart-item');
        if (!row) return;
        const id = row.dataset.id;
        const item = cart.get(id);
        if (!item) return;

        if (e.target.closest('.step-inc')) {
            if (item.qty < item.stok) item.qty += 1;
        } else if (e.target.closest('.step-dec')) {
            if (item.qty > 1) item.qty -= 1;
            else cart.delete(id);
        } else if (e.target.closest('.cart-remove')) {
            cart.delete(id);
        }
        renderCart();
    });

    catPills.addEventListener('click', function (e) {
        const pill = e.target.closest('.cat-pill');
        if (!pill) return;
        catPills.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
        activeCategory = pill.dataset.category;
        filterCatalog();
    });

    searchInput.addEventListener('input', filterCatalog);

    clearBtn.addEventListener('click', function () {
        cart.clear();
        bayarInput.value = 0;
        renderCart();
    });

    payMethods.addEventListener('click', function (e) {
        const btn = e.target.closest('.pay-method-btn');
        if (!btn) return;
        payMethods.querySelectorAll('.pay-method-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        metodeInput.value = btn.dataset.method;
        if (btn.dataset.method !== 'tunai' && currentTotal > 0) {
            bayarInput.value = currentTotal;
            updateTotals();
        }
    });

    document.getElementById('exact-cash-btn').addEventListener('click', function () {
        bayarInput.value = currentTotal;
        updateTotals();
    });

    document.querySelectorAll('[data-cash]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            bayarInput.value = btn.dataset.cash;
            updateTotals();
        });
    });

    bayarInput.addEventListener('input', updateTotals);

    form.addEventListener('submit', function () {
        checkoutBtn.disabled = true;
        checkoutBtn.textContent = 'Memproses...';
    });
})();
</script>
@endpush
