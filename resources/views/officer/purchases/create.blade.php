@extends('layouts.app')

@section('title', 'Buat Pembelian')

@section('content')
@php
    $isMemberSelected = old('is_member', request('is_member', '0')) == '1';
@endphp
<style>
    .purchase-header {
        margin-bottom: 32px;
    }

    .purchase-header h1 {
        font-size: 28px;
        font-weight: 800;
        color: #1f2937;
        margin: 0 0 8px 0;
    }

    .purchase-subtitle {
        color: #6b7280;
        font-size: 14px;
    }

    .form-section {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border: 1px solid #e5e7eb;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .product-item {
        display: grid;
        grid-template-columns: 80px 1fr auto 120px auto;
        gap: 16px;
        align-items: center;
        padding: 16px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        margin-bottom: 12px;
        transition: all 0.2s ease;
    }

    .product-item:hover {
        border-color: #3b82f6;
        background: #f0f9ff;
    }

    .product-image {
        width: 80px;
        height: 80px;
        object-fit: contain;
        border-radius: 8px;
        background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
        padding: 4px;
        border: 1px solid #dbeafe;
    }

    .product-info {
        flex: 1;
    }

    .product-name {
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 4px;
        font-size: 15px;
    }

    .product-details {
        font-size: 13px;
        color: #6b7280;
    }

    .qty-control {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .qty-btn {
        width: 32px;
        height: 32px;
        border: 2px solid #e5e7eb;
        background: white;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 700;
        font-size: 16px;
        transition: all 0.2s ease;
        color: #1f2937;
    }

    .qty-btn:hover {
        border-color: #3b82f6;
        background: #f0f9ff;
        color: #3b82f6;
    }

    .qty-input {
        width: 60px;
        padding: 8px 12px;
        border: 2px solid #e5e7eb;
        border-radius: 6px;
        text-align: center;
        font-weight: 600;
        font-size: 15px;
        color: #1f2937;
        background: white;
    }

    .qty-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .product-subtotal {
        text-align: right;
        font-weight: 700;
        color: #2563eb;
        font-size: 16px;
    }

    .empty-state {
        text-align: center;
        padding: 48px 20px;
        color: #6b7280;
    }

    .empty-state-icon {
        font-size: 48px;
        margin-bottom: 16px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .form-group {
        display: flex;
        updateTotals();
        gap: 12px;
        margin-top: 24px;
    }

    .btn {
        flex: 1;
        padding: 12px 24px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        text-align: center;
    }

    .btn-submit {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
    }

    .btn-cancel {
        background: #f3f4f6;
        color: #374151;
    }

    .btn-cancel:hover {
        background: #e5e7eb;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .product-item {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .product-image {
            width: 100%;
        }
    }
</style>

<div class="purchase-header">
    <h1>💳 Buat Pembelian Baru</h1>
    <p class="purchase-subtitle">Pilih produk dan lengkapi data pembayaran</p>
</div>

<form method="POST" action="{{ route('officer.purchases.store') }}" class="purchase-form">
    @csrf

    <!-- Pilih Produk Section -->
    <div class="form-section">
        <div class="section-title">📦 Pilih Produk</div>

        @if($products->isNotEmpty())
        <div class="products-list">
            @foreach($products as $index => $product)
                <div class="product-item" data-stock="{{ $product->stock }}">
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="product-image">

                    <div class="product-info">
                        <div class="product-name">{{ $product->name }}</div>
                        <div class="product-details">
                            💰 Rp {{ number_format((float) $product->price, 0, ',', '.') }} | 📊 Stok: {{ $product->stock }}
                        </div>
                    </div>

                    <div class="qty-control">
                        <button type="button" class="qty-btn qty-decrease" data-action="decrease">−</button>
                        <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $product->id }}">
                        <input
                            type="number"
                            step="1"
                            min="0"
                            max="{{ $product->stock }}"
                            value="0"
                            name="items[{{ $index }}][quantity]"
                            class="qty-input"
                            data-price="{{ (float) $product->price }}"
                            data-stock="{{ $product->stock }}"
                            readonly
                        >
                        <button type="button" class="qty-btn qty-increase" data-action="increase">+</button>
                    </div>

                    <div class="product-subtotal">Rp 0</div>
                </div>
            @endforeach
        </div>

        <p class="form-helper" style="margin-top: 12px;">ℹ️ Isi quantity produk yang dibeli. Produk dengan qty 0 akan diabaikan.</p>
        @else
        <div class="empty-state">
            <div class="empty-state-icon">📭</div>
            <p style="font-weight: 600; margin-bottom: 4px;">Tidak ada produk yang tersedia</p>
            <p style="font-size: 13px;">Semua produk sedang habis atau belum ada stok.</p>
        </div>
        @endif
    </div>

    <!-- Info Member & Pembayaran Section -->
    <div class="form-section">
        <div class="section-title">💰 Info Member & Pembayaran</div>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">👤 Apakah member?</label>
                <select name="is_member" id="isMember" class="form-select">
                    <option value="0" {{ old('is_member', request('is_member', '0')) == '0' ? 'selected' : '' }}>Bukan member</option>
                    <option value="1" {{ old('is_member', request('is_member')) == '1' ? 'selected' : '' }}>Member</option>
                </select>
            </div>

            <div id="memberPhoneContainer" class="form-group {{ $isMemberSelected ? '' : 'hidden' }}">
                <label class="form-label">📱 No HP Member</label>
                <input
                    type="text"
                    name="member_phone"
                    id="memberPhone"
                    class="form-input"
                    value="{{ old('member_phone', request('member_phone')) }}"
                    placeholder="Masukkan no HP member"
                    {{ $isMemberSelected ? 'required' : 'disabled' }}
                >
                <a href="{{ route('officer.members.create', ['from_purchase' => 1]) }}" class="add-member-link">
                    + Tambah member baru
                </a>
            </div>

            <div class="form-group">
                <label class="form-label">💵 Total Harga</label>
                <input
                    type="text"
                    id="totalPriceDisplay"
                    value="{{ 'Rp ' . number_format((float) old('total_price', 0), 0, ',', '.') }}"
                    class="form-input"
                    readonly
                >
                <input type="hidden" name="total_price" id="totalPrice" value="{{ old('total_price', 0) }}">
            </div>

            <div class="form-group">
                <label class="form-label">💳 Pembayaran</label>
                <input
                    type="text"
                    id="paymentDisplay"
                    value="{{ 'Rp ' . number_format((float) old('payment', 0), 0, ',', '.') }}"
                    class="form-input"
                    inputmode="numeric"
                    required
                >
                <input type="hidden" name="payment" id="payment" value="{{ old('payment', 0) }}">
                <p id="paymentWarning" class="form-helper error">
                    ⚠️ Pembayaran masih kurang dari total harga yang harus dibayar.
                </p>
            </div>

        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <button type="submit" class="btn btn-submit">✅ Selanjutnya</button>
        <a href="{{ route('officer.purchases.index') }}" class="btn btn-cancel">Batal</a>
    </div>
</form>

<script>
(function () {
    const qtyIncreaseButtons = document.querySelectorAll('.qty-increase');
    const qtyDecreaseButtons = document.querySelectorAll('.qty-decrease');
    const qtyInputs = document.querySelectorAll('.qty-input');
    const totalPriceDisplayInput = document.getElementById('totalPriceDisplay');
    const totalPriceInput = document.getElementById('totalPrice');
    const paymentDisplayInput = document.getElementById('paymentDisplay');
    const paymentInput = document.getElementById('payment');
    const paymentWarning = document.getElementById('paymentWarning');
    const isMember = document.getElementById('isMember');
    const memberPhoneContainer = document.getElementById('memberPhoneContainer');
    const memberPhone = document.getElementById('memberPhone');

    function parseNumeric(value) {
        return Number(String(value || '').replace(/\D/g, ''));
    }

    function formatRupiah(value) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value || 0));
    }

    function updateTotals() {
        let total = 0;

        qtyInputs.forEach((input) => {
            const qty = Number(input.value || 0);
            const price = Number(input.dataset.price || 0);
            const subtotal = qty * price;
            total += subtotal;

            const row = input.closest('.product-item');
            const subtotalEl = row ? row.querySelector('.product-subtotal') : null;

            if (subtotalEl) {
                subtotalEl.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);
            }
        });

        totalPriceInput.value = total.toFixed(2);
        if (totalPriceDisplayInput) {
            totalPriceDisplayInput.value = formatRupiah(total);
        }

        updatePaymentWarning();
    }

    function updatePaymentWarning() {
        const total = Number(totalPriceInput.value || 0);
        const payment = Number(paymentInput.value || 0);

        if (payment < total && payment > 0) {
            paymentWarning.classList.add('show');
        } else {
            paymentWarning.classList.remove('show');
        }
    }

    // Qty increase handlers
    qtyIncreaseButtons.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const input = btn.previousElementSibling;
            const current = Number(input.value || 0);
            const max = Number(input.max || 0);

            if (current < max) {
                input.value = current + 1;
                updateTotals();
            }
        });
    });

    // Qty decrease handlers
    qtyDecreaseButtons.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const input = btn.nextElementSibling;
            const current = Number(input.value || 0);

            if (current > 0) {
                input.value = current - 1;
                updateTotals();
            }
        });
    });

    function toggleMemberPhone() {
        if (isMember.value === '1') {
            memberPhoneContainer.classList.remove('hidden');
            memberPhone.required = true;
            memberPhone.disabled = false;
        } else {
            memberPhoneContainer.classList.add('hidden');
            memberPhone.required = false;
            memberPhone.disabled = true;
            memberPhone.value = '';
        }
    }

    // Member select handler
    isMember.addEventListener('change', toggleMemberPhone);

    // Payment warning handler
    paymentDisplayInput.addEventListener('input', function () {
        const numericValue = parseNumeric(this.value);
        paymentInput.value = numericValue;
        this.value = formatRupiah(numericValue);
        updatePaymentWarning();
    });

    paymentDisplayInput.addEventListener('blur', function () {
        const numericValue = parseNumeric(this.value);
        this.value = formatRupiah(numericValue);
        paymentInput.value = numericValue;
    });

    document.querySelector('.purchase-form').addEventListener('submit', function () {
        paymentInput.value = parseNumeric(paymentDisplayInput.value);
    });

    // Initialize
    toggleMemberPhone();
    paymentInput.value = parseNumeric(paymentDisplayInput.value);
    paymentDisplayInput.value = formatRupiah(paymentInput.value);
    updateTotals();
})();
</script>
@endsection
