@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<style>
    .page-header {
        margin-bottom: 32px;
    }

    .page-title {
        font-size: 28px;
        font-weight: 800;
        color: #1f2937;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }

    .product-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
        cursor: pointer;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
        border-color: #d1d5db;
    }

    .product-image-container {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
        display: flex;
        align-items: center;
        justify-content: center;
        aspect-ratio: 5 / 4;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 12px;
        background: white;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }

    .product-body {
        padding: 20px;
    }

    .product-name {
        font-size: 16px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
        min-height: 48px;
        display: flex;
        align-items: center;
    }

    .product-price {
        font-size: 24px;
        font-weight: 800;
        background: linear-gradient(135deg, #10b981, #059669);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 12px;
    }

    .stock-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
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

    .pagination-container {
        display: flex;
        justify-content: center;
        padding: 20px;
    }

    @media (max-width: 768px) {
        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 16px;
        }
    }

    .empty-state {
        text-align: center;
        padding: 48px 20px;
        background: linear-gradient(135deg, #f0f9ff, #f0fdf4);
        border-radius: 16px;
        border: 2px dashed #cbd5e1;
    }

    .empty-state-icon {
        font-size: 48px;
        margin-bottom: 16px;
    }

    .empty-state-text {
        color: #6b7280;
        font-size: 16px;
    }
</style>

<div class="page-header">
    <h1 class="page-title">📦 Daftar Produk</h1>
</div>

<div class="products-grid">
    @forelse($products as $product)
        <div class="product-card">
            <div class="product-image-container">
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="product-image">
            </div>
            <div class="product-body">
                <div class="product-name">{{ $product->name }}</div>
                <div class="product-price">{{ $product->formatPrice() }}</div>
                <span class="stock-badge {{ $product->stock > 20 ? 'stock-high' : ($product->stock > 5 ? 'stock-medium' : 'stock-low') }}">
                    Stok: {{ $product->stock }}
                </span>
            </div>
        </div>
    @empty
        <div style="grid-column: 1 / -1;">
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <div class="empty-state-text">Belum ada produk yang tersedia</div>
            </div>
        </div>
    @endforelse
</div>

<div class="pagination-container">
    {{ $products->links() }}
</div>
@endsection
