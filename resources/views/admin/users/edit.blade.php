@extends('layouts.app')

@section('title', 'Edit Pengguna')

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
        max-width: 600px;
        margin: 0 auto;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
    }

    .form-input,
    .form-select {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.2s ease;
    }

    .form-input:focus,
    .form-select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-input.error,
    .form-select.error {
        border-color: #ef4444;
    }

    .form-input.error:focus,
    .form-select.error:focus {
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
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

    .role-description {
        font-size: 12px;
        color: #6b7280;
        margin-top: 6px;
        padding: 8px;
        background: #f9fafb;
        border-radius: 6px;
        border-left: 3px solid #3b82f6;
    }

    .password-note {
        font-size: 12px;
        color: #6b7280;
        margin-top: 6px;
        padding: 8px;
        background: #fef3c7;
        border-radius: 6px;
        border-left: 3px solid #f59e0b;
    }

    @media (max-width: 768px) {
        .form-container {
            padding: 24px;
        }
    }
</style>

<div class="form-header">
    <h1 class="form-title">✏️ Edit Pengguna</h1>
    <p class="form-subtitle">Perbarui informasi pengguna: {{ $user->name }}</p>
</div>

<div class="form-container">
    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Nama -->
        <div class="form-group">
            <label class="form-label">👤 Nama Lengkap</label>
            <input type="text" name="name" class="form-input @error('name') error @enderror" 
                placeholder="Contoh: John Doe"
                value="{{ old('name', $user->name) }}" required>
            @error('name')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
            <label class="form-label">📧 Email</label>
            <input type="email" name="email" class="form-input @error('email') error @enderror" 
                placeholder="contoh@email.com"
                value="{{ old('email', $user->email) }}" required>
            @error('email')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label class="form-label">🔐 Password (Opsional)</label>
            <input type="password" name="password" class="form-input @error('password') error @enderror" 
                placeholder="Kosongkan jika tidak ingin mengubah password">
            <div class="password-note">
                💡 Biarkan kosong jika tidak ingin mengubah password pengguna
            </div>
            @error('password')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Konfirmasi Password -->
        <div class="form-group">
            <label class="form-label">🔑 Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-input" 
                placeholder="Ulangi password (jika diisi)">
        </div>

        <!-- Role -->
        <div class="form-group">
            <label class="form-label">🧑‍💼 Role</label>
            <select name="role" class="form-select @error('role') error @enderror" required>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="petugas" {{ old('role', $user->role) === 'petugas' ? 'selected' : '' }}>Petugas</option>
            </select>
            <div class="role-description" id="roleDesc">
                ℹ️ Pilih role untuk menentukan akses pengguna
            </div>
            @error('role')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Buttons -->
        <div class="form-buttons">
            <button type="submit" class="btn btn-submit">💾 Simpan Perubahan</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-cancel">Batal</a>
        </div>
    </form>
</div>

<script>
    const roleSelect = document.querySelector('select[name="role"]');
    const roleDesc = document.getElementById('roleDesc');
    const descriptions = {
        'admin': '🔒 Admin: Akses penuh untuk mengelola semua fitur sistem',
        'petugas': '🔓 Petugas: Akses terbatas hanya untuk transaksi pembelian'
    };

    roleSelect.addEventListener('change', function() {
        roleDesc.textContent = descriptions[this.value] || 'ℹ️ Pilih role untuk menentukan akses pengguna';
    });

    // Trigger initial role description
    roleSelect.dispatchEvent(new Event('change'));
</script>
@endsection
