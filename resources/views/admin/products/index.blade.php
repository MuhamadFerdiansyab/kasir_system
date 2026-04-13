@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('content')
<style>
    .products-page {
        max-width: 1280px;
        margin: 0 auto;
    }

    .page-hero {
        position: relative;
        overflow: hidden;
        border-radius: 26px;
        padding: 28px;
        margin-bottom: 24px;
        background:
            radial-gradient(circle at 88% 22%, rgba(255, 255, 255, 0.75) 0, rgba(255, 255, 255, 0) 34%),
            linear-gradient(125deg, #22d3ee 0%, #38bdf8 34%, #818cf8 66%, #f472b6 100%);
        box-shadow: 0 18px 35px rgba(14, 165, 233, 0.26);
    }

    .hero-content {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 20px;
        align-items: center;
    }

    .hero-title {
        margin: 0;
        color: #0b1230;
        font-size: 34px;
        line-height: 1.1;
        font-weight: 900;
        letter-spacing: -0.03em;
    }

    .hero-subtitle {
        margin: 9px 0 0;
        color: #172554;
        font-size: 14px;
        max-width: 620px;
    }

    .hero-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
    }

    .btn-add {
        background: linear-gradient(135deg, #1d4ed8, #2563eb);
        color: #ffffff;
        padding: 12px 22px;
        border-radius: 12px;
        border: 0;
        cursor: pointer;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        box-shadow: 0 9px 18px rgba(37, 99, 235, 0.34);
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 22px rgba(37, 99, 235, 0.4);
    }

    .summary-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 999px;
        padding: 8px 14px;
        font-size: 12px;
        font-weight: 700;
        color: #1e3a8a;
        background: rgba(255, 255, 255, 0.72);
        border: 1px solid rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(4px);
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
        gap: 16px;
    }

    .page-title {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(255px, 1fr));
        gap: 18px;
        margin-bottom: 32px;
    }

    .product-card {
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.08);
        transition: transform 0.28s ease, box-shadow 0.28s ease;
        border: 1px solid #dbeafe;
        display: flex;
        flex-direction: column;
        animation: cardEnter 0.45s ease both;
        animation-delay: var(--delay, 0s);
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 30px rgba(14, 116, 144, 0.19);
        border-color: #7dd3fc;
    }

    @keyframes cardEnter {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .product-image-container {
        width: 100%;
        padding: 16px;
        background:
            radial-gradient(circle at 18% 20%, rgba(255, 255, 255, 0.55) 0, rgba(255, 255, 255, 0) 38%),
            linear-gradient(145deg, #ecfeff, #dbeafe);
        display: flex;
        align-items: center;
        justify-content: center;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        position: relative;
    }

    .product-image-container::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, rgba(255, 255, 255, 0.14) 8%, rgba(255, 255, 255, 0) 45%);
        pointer-events: none;
    }

    .product-image-shell {
        width: 100%;
        height: 100%;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #bfdbfe;
        background: #ffffff;
        box-shadow:
            0 8px 16px rgba(14, 116, 144, 0.16),
            inset 0 1px 0 rgba(255, 255, 255, 0.85);
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
        border-radius: 14px;
        background: #ffffff;
        filter: saturate(1.06) contrast(1.05) brightness(1.02);
        image-rendering: -webkit-optimize-contrast;
        transform: scale(1) translateZ(0);
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.01) translateZ(0);
    }

    .product-body {
        padding: 18px 18px 16px;
    }

    .product-name {
        font-size: 19px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 10px;
        min-height: 52px;
        display: flex;
        align-items: center;
        line-height: 1.3;
    }

    .product-price {
        font-size: 35px;
        font-weight: 800;
        background: linear-gradient(135deg, #f59e0b, #f97316 45%, #ea580c 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1;
        margin-bottom: 14px;
    }

    .stock-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .stock-high {
        background: #d1fae5;
        color: #065f46;
    }

    .stock-medium {
        background: #fef3c7;
        color: #92400e;
    }

    .stock-low {
        background: #fee2e2;
        color: #991b1b;
    }

    .product-actions {
        display: flex;
        gap: 8px;
        flex-wrap: nowrap;
    }

    .btn-action {
        flex: 1 1 0;
        min-width: 0;
        padding: 10px 10px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 700;
        font-size: 13px;
        transition: all 0.2s ease;
        text-decoration: none;
        text-align: center;
        white-space: nowrap;
    }

    .btn-edit {
        background: #dbeafe;
        color: #1e40af;
    }

    .btn-edit:hover {
        background: #bfdbfe;
        transform: translateY(-1px);
    }

    .btn-stock {
        background: #d1fae5;
        color: #065f46;
    }

    .btn-stock:hover {
        background: #a7f3d0;
        transform: translateY(-1px);
    }

    .btn-delete {
        background: #fee2e2;
        color: #991b1b;
    }

    .btn-delete:hover {
        background: #fecaca;
        transform: translateY(-1px);
    }

    .pagination-container {
        display: flex;
        justify-content: center;
        padding: 6px 0 20px;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 50;
        align-items: center;
        justify-content: center;
    }

    .modal.show {
        display: flex;
    }

    .modal-content {
        background: #ffffff;
        border-radius: 16px;
        padding: 32px;
        width: 90%;
        max-width: 400px;
        box-shadow: 0 20px 25px rgba(0, 0, 0, 0.15);
        border: 1px solid #dbeafe;
    }

    .modal-title {
        font-size: 20px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }

    .form-input {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: border-color 0.2s;
    }

    .form-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .modal-buttons {
        display: flex;
        gap: 12px;
        margin-top: 24px;
    }

    .btn-modal {
        flex: 1;
        padding: 10px 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s;
    }

    .btn-submit {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
    }

    .btn-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-cancel {
        background: #f3f4f6;
        color: #374151;
    }

    .btn-cancel:hover {
        background: #e5e7eb;
    }

    @media (max-width: 768px) {
        .hero-content {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .hero-right {
            align-items: flex-start;
        }

        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 16px;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .btn-action {
            font-size: 12px;
            padding: 9px 8px;
        }
    }

    @media (max-width: 560px) {
        .product-price {
            font-size: 29px;
        }
    }
</style>

<div class="products-page">
    <section class="page-hero">
        <div class="hero-content">
            <div>
                <h1 class="hero-title">Manajemen Produk</h1>
                <p class="hero-subtitle">Kelola katalog produk dengan tampilan yang lebih modern, rapi, dan nyaman dipantau setiap hari.</p>
            </div>
            <div class="hero-right">
                <a href="{{ route('admin.products.create') }}" class="btn-add">
                    <span>＋</span>
                    <span>Tambah Produk</span>
                </a>
                <span class="summary-chip">Total Produk di Halaman Ini: {{ $products->count() }}</span>
            </div>
        </div>
    </section>

    <div class="page-header">
        <h2 class="page-title">Daftar Produk</h2>
    </div>

    <div class="products-grid">
        @foreach($products as $product)
        <div class="product-card" style="--delay: {{ $loop->index * 0.04 }}s;">
            <div class="product-image-container">
                <div class="product-image-shell">
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="product-image">
                </div>
            </div>
            <div class="product-body">
                <div class="product-name">{{ $product->name }}</div>
                <div class="product-price">{{ $product->formatPrice() }}</div>
                <span class="stock-badge {{ $product->stock > 20 ? 'stock-high' : ($product->stock > 5 ? 'stock-medium' : 'stock-low') }}">
                    Stok: {{ $product->stock }}
                </span>
                <div class="product-actions">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn-action btn-edit">✏️ Edit</a>
                    <button onclick="updateStockModal('{{ $product->id }}')" class="btn-action btn-stock">📊 Stok</button>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display: contents;" onsubmit="return confirm('Yakin hapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action btn-delete">🗑️ Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="pagination-container">
        {{ $products->links() }}
    </div>
</div>

<!-- Update Stock Modal -->
<div id="stockModal" class="modal">
    <div class="modal-content">
        <h2 class="modal-title">Update Stok Produk</h2>
        <form id="stockForm" method="POST" action="">
            @csrf
            <div class="form-group">
                <label class="form-label">Stok Baru</label>
                <input type="number" name="stock" id="stockInput" class="form-input" required min="0">
            </div>
            <div class="modal-buttons">
                <button type="submit" class="btn-modal btn-submit">💾 Simpan</button>
                <button type="button" onclick="closeStockModal()" class="btn-modal btn-cancel">❌ Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function updateStockModal(productId) {
    const form = document.getElementById('stockForm');
    form.action = `{{ url('admin/products') }}/${productId}/update-stock`;
    document.getElementById('stockInput').value = '';
    document.getElementById('stockModal').classList.add('show');
}

function closeStockModal() {
    document.getElementById('stockModal').classList.remove('show');
}

document.getElementById('stockModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeStockModal();
    }
});
</script>
@endsection