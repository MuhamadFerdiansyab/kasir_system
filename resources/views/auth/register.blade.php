@extends('layouts.guest')

@section('title', 'Daftar Akun - Kasir System')

@section('content')
<div class="register-page">
    <div class="register-overlay"></div>

    <div class="register-shell">
        <section class="register-card" aria-label="Form register">
            <header class="register-head">
                <div class="brand-chip">KasirSystem</div>
                <h1>Buat Akun Baru</h1>
                <p>Daftarkan akun petugas untuk mulai menggunakan sistem kasir modern.</p>
            </header>

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="register-form">
                @csrf

                <div class="field-group">
                    <label for="name">Nama Lengkap</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Budi Santoso"
                        class="field-input @error('name') is-invalid @enderror"
                        required
                        autocomplete="name"
                    >
                    @error('name')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field-group">
                    <label for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Contoh: kasir@mail.com"
                        class="field-input @error('email') is-invalid @enderror"
                        required
                        autocomplete="email"
                    >
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field-group">
                    <label for="password">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        class="field-input @error('password') is-invalid @enderror"
                        required
                        autocomplete="new-password"
                    >
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        class="field-input"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="submit-btn">Daftar Akun</button>

                <a href="{{ route('landing') }}" class="back-link in-card">
                    <span class="back-link-icon" aria-hidden="true">&larr;</span>
                    <span class="back-link-text">Kembali ke Beranda</span>
                </a>

                <p class="login-link">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Masuk di sini</a>
                </p>
            </form>
        </section>
    </div>
</div>

<style>
    .register-page {
        position: relative;
        min-height: 100vh;
        background:
            radial-gradient(circle at 15% 15%, rgba(191, 219, 254, 0.45) 0, transparent 36%),
            radial-gradient(circle at 84% 84%, rgba(147, 197, 253, 0.34) 0, transparent 34%),
            linear-gradient(135deg, #1d4ed8 0%, #2563eb 48%, #60a5fa 100%);
        font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 28px 16px;
        overflow: hidden;
    }

    .register-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.03), rgba(255, 255, 255, 0.08));
        pointer-events: none;
    }

    .register-shell {
        position: relative;
        width: 100%;
        max-width: 470px;
    }

    .register-card {
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid #dbeafe;
        border-radius: 24px;
        padding: 28px 24px;
        box-shadow: 0 30px 60px rgba(15, 23, 42, 0.22);
        backdrop-filter: blur(10px);
    }

    .register-head {
        text-align: center;
        margin-bottom: 20px;
    }

    .brand-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 30px;
        padding: 0 14px;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.06em;
        margin-bottom: 10px;
        border: 1px solid #bfdbfe;
    }

    .register-head h1 {
        margin: 0;
        color: #0f172a;
        font-size: 36px;
        line-height: 1.12;
        letter-spacing: -0.02em;
    }

    .register-head p {
        margin: 10px 0 0;
        color: #475569;
        font-size: 15px;
        line-height: 1.6;
    }

    .alert {
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 14px;
        font-size: 14px;
    }

    .alert ul {
        margin: 0;
        padding-left: 18px;
    }

    .alert li + li {
        margin-top: 4px;
    }

    .alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .register-form {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .field-group label {
        display: block;
        margin-bottom: 7px;
        color: #334155;
        font-size: 14px;
        font-weight: 700;
    }

    .field-input {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 11px 13px;
        font-size: 15px;
        color: #0f172a;
        background: #ffffff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .field-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.14);
        outline: none;
    }

    .field-input.is-invalid {
        border-color: #ef4444;
        background: #fef2f2;
    }

    .field-error {
        margin: 6px 0 0;
        color: #dc2626;
        font-size: 13px;
        font-weight: 600;
    }

    .submit-btn {
        margin-top: 2px;
        border: none;
        border-radius: 12px;
        padding: 12px 16px;
        background: linear-gradient(135deg, #1d4ed8, #2563eb);
        color: #ffffff;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 12px 24px rgba(37, 99, 235, 0.28);
    }

    .submit-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 16px 28px rgba(37, 99, 235, 0.34);
    }

    .submit-btn:focus-visible {
        outline: 3px solid rgba(191, 219, 254, 0.9);
        outline-offset: 2px;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: #1d4ed8;
        text-decoration: none;
        font-weight: 700;
        width: 100%;
        box-sizing: border-box;
        justify-content: center;
        margin-top: 2px;
        margin-bottom: 2px;
        padding: 8px 12px 8px 8px;
        border: 1px solid #dbeafe;
        border-radius: 999px;
        background: #f8fbff;
        transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
    }

    .back-link:hover {
        transform: translateY(-1px);
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .back-link-icon {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        color: #1e40af;
        font-weight: 800;
        line-height: 1;
        font-size: 15px;
        flex-shrink: 0;
        border: 1px solid #dbeafe;
    }

    .back-link-text {
        font-size: 14px;
        letter-spacing: 0.01em;
    }

    .login-link {
        margin: 2px 0 0;
        text-align: center;
        font-size: 14px;
        color: #64748b;
    }

    .login-link a {
        color: #1d4ed8;
        font-weight: 700;
        text-decoration: none;
    }

    .login-link a:hover {
        text-decoration: underline;
    }

    .note-box {
        margin-top: 16px;
        padding: 12px 14px;
        border: 1px solid #bfdbfe;
        background: #eff6ff;
        border-radius: 12px;
    }

    .note-title {
        margin: 0;
        color: #1e40af;
        font-size: 13px;
        font-weight: 700;
    }

    .note-box ul {
        margin: 8px 0 0;
        padding-left: 18px;
        color: #334155;
        font-size: 13px;
        line-height: 1.5;
    }

    .note-box li + li {
        margin-top: 4px;
    }

    @media (max-width: 640px) {
        .register-page {
            padding: 18px 12px;
        }

        .register-card {
            border-radius: 18px;
            padding: 22px 18px;
        }

        .register-head h1 {
            font-size: 30px;
        }
    }
</style>
@endsection
