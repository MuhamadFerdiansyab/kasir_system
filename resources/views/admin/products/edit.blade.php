@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<style>
    .edit-product-page {
        max-width: 1100px;
        margin: 0 auto;
    }

    .edit-product-hero {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        padding: 28px 30px;
        margin-bottom: 24px;
        background: linear-gradient(120deg, #fb923c 0%, #facc15 45%, #22d3ee 100%);
        box-shadow: 0 14px 30px rgba(249, 115, 22, 0.22);
        color: #1f2937;
    }

    .edit-product-hero::after {
        content: '';
        position: absolute;
        right: -70px;
        top: -50px;
        width: 220px;
        height: 220px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.3);
    }

    .hero-title {
        font-size: 34px;
        line-height: 1.1;
        font-weight: 900;
        letter-spacing: -0.02em;
        margin: 0 0 8px;
        position: relative;
        z-index: 1;
    }

    .hero-subtitle {
        margin: 0;
        font-size: 14px;
        color: #374151;
        max-width: 520px;
        position: relative;
        z-index: 1;
    }

    .edit-product-card {
        background: #ffffff;
        border: 1px solid #fde68a;
        border-radius: 22px;
        padding: 28px;
        box-shadow: 0 14px 38px rgba(15, 23, 42, 0.08);
    }

    .product-edit-grid {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
        gap: 22px;
    }

    .form-section {
        background: #fff;
        border: 1px solid #f3f4f6;
        border-radius: 16px;
        padding: 20px;
    }

    .section-title {
        margin: 0 0 16px;
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: none;
        letter-spacing: 0;
    }

    .form-input,
    .form-textarea,
    .file-input {
        width: 100%;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        padding: 12px 14px;
        color: #0f172a;
        font-size: 14px;
        transition: 0.2s ease;
    }

    .form-textarea {
        resize: vertical;
        min-height: 130px;
    }

    .form-input:focus,
    .form-textarea:focus,
    .file-input:focus {
        outline: none;
        border-color: #06b6d4;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
    }

    .form-input.is-error,
    .form-textarea.is-error,
    .file-input.is-error {
        border-color: #fb7185;
        background: #fff1f2;
    }

    .field-error {
        display: inline-block;
        margin-top: 7px;
        color: #be123c;
        font-size: 13px;
        font-weight: 600;
    }

    .input-hint {
        display: block;
        margin-top: 7px;
        color: #64748b;
        font-size: 12px;
    }

    .preview-card {
        background: linear-gradient(180deg, #fefce8 0%, #ecfeff 100%);
        border: 1px solid #fde68a;
        border-radius: 16px;
        padding: 16px;
    }

    .preview-image {
        width: 100%;
        aspect-ratio: 1/1;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid #fff;
        box-shadow: 0 8px 18px rgba(14, 116, 144, 0.18);
        background: #e2e8f0;
    }

    .preview-meta {
        margin-top: 12px;
        padding: 10px 12px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.75);
        color: #334155;
        font-size: 13px;
        line-height: 1.5;
    }

    .preview-meta strong {
        color: #0f172a;
    }

    .actions {
        display: flex;
        gap: 12px;
        margin-top: 6px;
    }

    .btn {
        text-decoration: none;
        border: 0;
        border-radius: 12px;
        padding: 12px 18px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s ease;
        text-align: center;
    }

    .btn-primary {
        flex: 1;
        background: linear-gradient(135deg, #0ea5e9, #0284c7);
        color: #fff;
        box-shadow: 0 10px 20px rgba(2, 132, 199, 0.28);
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 24px rgba(2, 132, 199, 0.32);
    }

    .btn-secondary {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
    }

    .btn-secondary:hover {
        background: #e2e8f0;
    }

    @media (max-width: 900px) {
        .product-edit-grid {
            grid-template-columns: 1fr;
        }

        .edit-product-card {
            padding: 18px;
        }

        .edit-product-hero {
            padding: 22px;
        }

        .hero-title {
            font-size: 28px;
        }
    }

    @media (max-width: 640px) {
        .actions {
            flex-direction: column;
        }
    }
</style>

<div class="edit-product-page">
    <div class="edit-product-hero">
        <h1 class="hero-title">Edit Produk</h1>
        <p class="hero-subtitle">
            Perbarui detail produk agar katalog tetap menarik, jelas, dan siap dijual.
        </p>
    </div>

    <div class="edit-product-card">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="product-edit-grid">
                <section class="form-section">
                    <h2 class="section-title">Informasi Utama</h2>

                    <div class="form-group">
                        <label class="form-label" for="name">Nama Produk</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            class="form-input @error('name') is-error @enderror"
                            value="{{ old('name', $product->name) }}"
                            required
                        >
                        @error('name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="price">Harga (Rp)</label>
                        <input
                            id="price"
                            type="number"
                            name="price"
                            step="0.01"
                            class="form-input @error('price') is-error @enderror"
                            value="{{ old('price', $product->price) }}"
                            required
                        >
                        @error('price')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="stockPreview">Stok (Tidak Dapat Diubah)</label>
                        <input
                            id="stockPreview"
                            type="number"
                            class="form-input"
                            value="{{ $product->stock }}"
                            disabled
                        >
                        <small class="input-hint">Gunakan fitur Update Stok dari daftar produk untuk mengubah jumlah stok.</small>
                    </div>
                </section>

                <section class="form-section">
                    <h2 class="section-title">Media Produk</h2>

                    <div class="preview-card">
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="preview-image">
                        <div class="preview-meta">
                            <div><strong>Produk:</strong> {{ $product->name }}</div>
                            <div><strong>Stok Saat Ini:</strong> {{ $product->stock }}</div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top: 16px;">
                        <label class="form-label" for="image">Ubah Gambar Produk</label>
                        <input
                            id="image"
                            type="file"
                            name="image"
                            class="file-input @error('image') is-error @enderror"
                            accept="image/*"
                        >
                        <small class="input-hint">Kosongkan jika tidak ingin mengubah gambar.</small>
                        @error('image')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </section>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection