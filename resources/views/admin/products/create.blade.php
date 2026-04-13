@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<style>
    .form-header {
        margin-bottom: 32px;
    }

    .form-title {
        font-size: 28px;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 8px;
    }

    .form-subtitle {
        color: #6b7280;
        font-size: 14px;
    }

    .form-container {
        background: white;
        border-radius: 16px;
        padding: 32px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border: 1px solid #e5e7eb;
        max-width: 700px;
        margin: 0 auto;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-group.two-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.2s ease;
    }

    .form-input:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-input.error,
    .form-textarea.error {
        border-color: #ef4444;
    }

    .form-input.error:focus,
    .form-textarea.error:focus {
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .form-textarea {
        resize: vertical;
        min-height: 120px;
    }

    .file-input-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }

    .file-label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 20px 16px;
        border: 2px dashed #cbd5e1;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        background: #f9fafb;
    }

    .file-label:hover {
        border-color: #3b82f6;
        background: #f0f9ff;
    }

    .file-label-text {
        color: #6b7280;
        font-weight: 500;
    }

    .file-label-icon {
        font-size: 20px;
    }

    .file-input {
        display: none;
    }

    .error-message {
        display: block;
        color: #ef4444;
        font-size: 13px;
        margin-top: 6px;
        font-weight: 500;
    }

    .form-buttons {
        display: flex;
        gap: 12px;
        margin-top: 32px;
    }

    .btn {
        flex: 1;
        padding: 12px 24px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s ease;
        text-decoration: none;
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

    .success-icon {
        font-size: 24px;
    }

    @media (max-width: 768px) {
        .form-container {
            padding: 24px;
        }

        .form-group.two-columns {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="form-header">
    <h1 class="form-title">📦 Tambah Produk Baru</h1>
    <p class="form-subtitle">Tambahkan produk baru ke dalam sistemmu</p>
</div>

<div class="form-container">
    <form id="productCreateForm" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf

        <!-- Nama Produk -->
        <div class="form-group">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="name" class="form-input @error('name') error @enderror" 
                placeholder="Contoh: Kopi Arabika Premium"
                value="{{ old('name') }}" data-required-label="Nama Produk" required>
            <span class="error-message client-error" data-error-for="name" style="display: none;"></span>
            @error('name')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        <!-- Harga & Stok -->
        <div class="form-group two-columns">
            <div>
                <label class="form-label">💰 Harga (Rp)</label>
                <input type="text" id="price_display"
                    class="form-input @error('price') error @enderror"
                    placeholder="Rp 0"
                    value="{{ old('price') ? 'Rp ' . number_format((float) old('price'), 0, ',', '.') : '' }}"
                    inputmode="numeric" data-required-label="Harga" required>
                <input type="hidden" name="price" id="price" value="{{ old('price') }}">
                <span class="error-message client-error" data-error-for="price" style="display: none;"></span>
                @error('price')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="form-label">📊 Stok</label>
                <input type="number" name="stock" 
                    class="form-input @error('stock') error @enderror" 
                    placeholder="0"
                    value="{{ old('stock') }}" data-required-label="Stok" required>
                <span class="error-message client-error" data-error-for="stock" style="display: none;"></span>
                @error('stock')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Gambar Produk -->
        <div class="form-group">
            <label class="form-label">🖼️ Gambar Produk</label>
            <div class="file-input-wrapper">
                <label class="file-label" for="imageInput">
                    <span class="file-label-icon">📤</span>
                    <span class="file-label-text">Klik untuk memilih gambar atau drag & drop</span>
                </label>
                <input type="file" name="image" id="imageInput" class="file-input" accept="image/*" data-required-label="Gambar Produk" required>
                <div id="fileNameDisplay" style="margin-top: 8px; color: #6b7280; font-size: 13px;"></div>
            </div>
            <span class="error-message client-error" data-error-for="image" style="display: none;"></span>
            @error('image')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Buttons -->
        <div class="form-buttons">
            <button type="submit" class="btn btn-submit">
                <span class="success-icon">✅</span> Simpan Produk
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-cancel">Batal</a>
        </div>
    </form>
</div>

<script>
    // File input display
    const fileInput = document.getElementById('imageInput');
    const fileNameDisplay = document.getElementById('fileNameDisplay');

    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            fileNameDisplay.textContent = '✅ ' + this.files[0].name;
            fileNameDisplay.style.color = '#10b981';
        }
    });

    // Drag and drop
    const fileLabel = document.querySelector('.file-label');
    
    fileLabel.addEventListener('dragover', (e) => {
        e.preventDefault();
        fileLabel.style.borderColor = '#3b82f6';
        fileLabel.style.background = '#f0f9ff';
    });

    fileLabel.addEventListener('dragleave', () => {
        fileLabel.style.borderColor = '#cbd5e1';
        fileLabel.style.background = '#f9fafb';
    });

    fileLabel.addEventListener('drop', (e) => {
        e.preventDefault();
        fileLabel.style.borderColor = '#cbd5e1';
        fileLabel.style.background = '#f9fafb';
        
        if (e.dataTransfer.files) {
            fileInput.files = e.dataTransfer.files;
            const event = new Event('change', { bubbles: true });
            fileInput.dispatchEvent(event);
        }
    });

    // Keep user-facing value in rupiah format while submitting numeric value.
    const priceInput = document.getElementById('price_display');
    const priceHiddenInput = document.getElementById('price');

    function formatRupiah(value) {
        if (!value) {
            return '';
        }

        return 'Rp ' + Number(value).toLocaleString('id-ID');
    }

    priceInput.addEventListener('input', function () {
        const numericValue = this.value.replace(/\D/g, '');

        priceHiddenInput.value = numericValue;
        this.value = formatRupiah(numericValue);
    });

    priceInput.addEventListener('blur', function () {
        if (!priceHiddenInput.value) {
            this.value = '';
        }
    });

    const form = document.getElementById('productCreateForm');

    function setClientError(fieldName, message) {
        const errorEl = form.querySelector('[data-error-for="' + fieldName + '"]');
        if (!errorEl) {
            return;
        }

        if (message) {
            errorEl.textContent = message;
            errorEl.style.display = 'block';
            return;
        }

        errorEl.textContent = '';
        errorEl.style.display = 'none';
    }

    function toggleFieldErrorClass(field, hasError) {
        if (!field) {
            return;
        }

        if (hasError) {
            field.classList.add('error');
            return;
        }

        field.classList.remove('error');
    }

    form.addEventListener('submit', function (event) {
        priceHiddenInput.value = priceInput.value.replace(/\D/g, '');

        let hasAnyError = false;
        const requiredFieldConfig = [
            { key: 'name', field: form.querySelector('[name="name"]'), label: 'Nama Produk' },
            { key: 'price', field: priceInput, label: 'Harga Produk' },
            { key: 'stock', field: form.querySelector('[name="stock"]'), label: 'Stok Produk' },
            { key: 'image', field: fileInput, label: 'Gambar Produk', isFile: true },
        ];

        requiredFieldConfig.forEach((item) => {
            const isEmpty = item.isFile
                ? !(item.field.files && item.field.files.length > 0)
                : !(item.field.value || '').trim();

            if (isEmpty) {
                hasAnyError = true;
                toggleFieldErrorClass(item.field, true);
                setClientError(item.key, item.label + ' harus diisi!');
                return;
            }

            toggleFieldErrorClass(item.field, false);
            setClientError(item.key, '');
        });

        if (hasAnyError) {
            event.preventDefault();
        }
    });

    form.querySelector('[name="name"]').addEventListener('input', function () {
        if (this.value.trim()) {
            toggleFieldErrorClass(this, false);
            setClientError('name', '');
        }
    });

    priceInput.addEventListener('input', function () {
        if (this.value.trim()) {
            toggleFieldErrorClass(this, false);
            setClientError('price', '');
        }
    });

    form.querySelector('[name="stock"]').addEventListener('input', function () {
        if (this.value.trim()) {
            toggleFieldErrorClass(this, false);
            setClientError('stock', '');
        }
    });

    fileInput.addEventListener('change', function () {
        if (this.files && this.files.length > 0) {
            toggleFieldErrorClass(this, false);
            setClientError('image', '');
        }
    });
</script>
@endsection