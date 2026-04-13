@extends('layouts.app')

@section('title', 'Tambah Pembelian')

@section('content')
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

    .purchase-container {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 20px;
    }

    .products-section {
        background: white;
        border-radius: 16px;
        padding: 24px;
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

    .product-row {
        display: grid;
        grid-template-columns: 80px 1fr auto auto;
        gap: 16px;
        align-items: center;
        padding: 16px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        margin-bottom: 12px;
        transition: all 0.2s ease;
    }

    .product-row:hover {
        border-color: #10b981;
        background: #f0fdf4;
    }

    .product-image {
        width: 80px;
        height: 80px;
        object-fit: contain;
        border-radius: 8px;
        background: linear-gradient(135deg, #f0fdf4, #dcfce7);
        padding: 4px;
        border: 1px solid #86efac;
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

    .qty-section {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }

    .qty-label {
        font-size: 12px;
        color: #6b7280;
        font-weight: 600;
    }

    .qty-controls {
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
        border-color: #10b981;
        background: #f0fdf4;
        color: #059669;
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
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .product-subtotal {
        text-align: right;
        font-weight: 700;
        color: #059669;
        font-size: 15px;
        min-width: 100px;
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

    .summary-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border: 1px solid #e5e7eb;
        height: fit-content;
        position: sticky;
        top: 100px;
    }

    .summary-title {
        font-size: 16px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 16px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        font-size: 14px;
        color: #6b7280;
        border-bottom: 1px solid #e5e7eb;
    }

    .summary-item:last-child {
        border-bottom: none;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        margin-top: 12px;
        font-size: 16px;
        font-weight: 700;
        color: #1f2937;
        border-top: 2px solid #e5e7eb;
    }

    .summary-total-value {
        background: linear-gradient(135deg, #10b981, #059669);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .checkout-btn {
        width: 100%;
        padding: 14px;
        margin-top: 16px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .checkout-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3);
    }

    .checkout-btn:disabled {
        background: #cbd5e1;
        cursor: not-allowed;
        transform: none;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-label {
        font-size: 14px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
    }

    .form-input,
    .form-select {
        padding: 12px 14px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.2s ease;
    }

    .form-input:focus,
    .form-select:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    @media (max-width: 768px) {
        .purchase-container {
            grid-template-columns: 1fr;
        }

        .summary-card {
            position: static;
        }

        .product-row {
            grid-template-columns: 1fr;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="purchase-header">
    <h1>💳 Proses Pembelian Baru</h1>
    <p class="purchase-subtitle">Pilih produk dan isi data pembayaran</p>
</div>

<div class="purchase-container">
    <!-- Daftar Produk -->
    <div class="products-section">
        <div class="section-title">📦 Daftar Produk</div>

        <div id="productsList">
            @foreach($products as $product)
            <div class="product-row" data-product-id="{{ $product->id }}" data-price="{{ (float) $product->price }}" data-stock="{{ $product->stock }}">
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="product-image">

                <div class="product-info">
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-details">
                        💰 {{ $product->formatPrice() }} | 📊 Stok: {{ $product->stock }}
                    </div>
                </div>

                <div class="qty-section">
                    <label class="qty-label">Qty</label>
                    <div class="qty-controls">
                        <button type="button" class="qty-btn qty-decrease" data-product-id="{{ $product->id }}">−</button>
                        <input type="number" id="qty_{{ $product->id }}" value="0" min="0" max="{{ $product->stock }}" 
                            class="qty-input" data-product-id="{{ $product->id }}" readonly>
                        <button type="button" class="qty-btn qty-increase" data-product-id="{{ $product->id }}">+</button>
                    </div>
                </div>

                <div class="product-subtotal" data-product-id="{{ $product->id }}">Rp 0</div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Cart Summary -->
    <div class="summary-card">
        <div class="summary-title">📊 Ringkasan</div>
        
        <div id="cartItems" class="cart-items"></div>

        <div class="summary-total">
            <span>Subtotal:</span>
            <span class="summary-total-value" id="subtotal">Rp 0</span>
        </div>

        <button type="button" class="checkout-btn" onclick="proceedToMember()">
            Lanjut Ke Pembayaran →
        </button>
    </div>
</div>

<form id="purchaseForm" action="{{ route('admin.purchases.store') }}" method="POST" style="display: none;">
    @csrf
</form>

<script>
const products = @json($products->keyBy('id')->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'price' => (float)$p->price, 'stock' => $p->stock, 'formatted_price' => $p->formatPrice()]));

// QTY Buttons
document.querySelectorAll('.qty-increase').forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        const productId = btn.dataset.productId;
        const input = document.getElementById(`qty_${productId}`);
        const current = parseInt(input.value) || 0;
        const max = parseInt(input.max) || 0;
        
        if (current < max) {
            input.value = current + 1;
            updateCart();
        }
    });
});

document.querySelectorAll('.qty-decrease').forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        const productId = btn.dataset.productId;
        const input = document.getElementById(`qty_${productId}`);
        const current = parseInt(input.value) || 0;
        
        if (current > 0) {
            input.value = current - 1;
            updateCart();
        }
    });
});

function updateCart() {
    let total = 0;
    let cartHTML = '';

    products.forEach((product) => {
        const qty = parseInt(document.getElementById(`qty_${product.id}`).value) || 0;
        const subtotal = product.price * qty;
        
        // Update row subtotal
        document.querySelector(`[data-product-id="${product.id}"].product-subtotal`).textContent = 
            'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);

        if (qty > 0) {
            total += subtotal;
            cartHTML += `<div class="summary-item"><span>${product.name} x ${qty}</span><span>Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}</span></div>`;
        }
    });

    document.getElementById('cartItems').innerHTML = cartHTML;
    document.getElementById('subtotal').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(total)}`;
    
    document.querySelector('.checkout-btn').disabled = total === 0;
}

function proceedToMember() {
    const items = [];
    let total = 0;

    products.forEach((product) => {
        const qty = parseInt(document.getElementById(`qty_${product.id}`).value) || 0;
        if (qty > 0) {
            items.push({
                product_id: product.id,
                quantity: qty
            });
            total += product.price * qty;
        }
    });

    if (items.length === 0) {
        alert('❌ Pilih produk terlebih dahulu');
        return;
    }

    // Simpan ke form dan submit
    const form = document.getElementById('purchaseForm');
    form.innerHTML = `
        <input type="hidden" name="items" value='${JSON.stringify(items)}'>
        <input type="hidden" name="total_price" value='${total}'>
    `;
    form.submit();
}

// Initialize
updateCart();
</script>
@endsection