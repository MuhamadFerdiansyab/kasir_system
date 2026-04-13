@extends('layouts.guest')

@section('title', ($title ?? 'Login') . ' - Kasir System')

@section('content')
<div class="login-page">
    <div class="login-overlay"></div>

    <div class="login-shell">
        <section class="login-card" aria-label="Form login">
            <header class="login-head">
                <div class="brand-chip">KasirSystem</div>
                <h1>Masuk ke Akun</h1>
                <p>{{ $description ?? 'Sistem manajemen penjualan terpadu untuk operasional kasir yang cepat.' }}</p>
            </header>

            @if(session('success'))
                <div class="alert alert-success" role="status">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $formAction ?? route('login.store') }}" class="login-form">
                @csrf

                <div class="field-group">
                    <label for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email Anda"
                        class="field-input @error('email') is-invalid @enderror"
                        required
                        autofocus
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
                        placeholder="Masukkan password"
                        class="field-input @error('password') is-invalid @enderror"
                        required
                        autocomplete="current-password"
                    >
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="remember-wrap" for="remember">
                    <input type="checkbox" id="remember" name="remember">
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="submit-btn">Login</button>

                <a href="{{ route('landing') }}" class="back-link in-card">
                    <span class="back-link-icon" aria-hidden="true">&larr;</span>
                    <span class="back-link-text">Kembali ke Beranda</span>
                </a>

                @if(($showRegisterLink ?? true))
                    <p class="register-link">
                        Belum punya akun?
                        <a href="{{ route('register') }}">Daftar di sini</a>
                    </p>
                @endif
            </form>
        </section>

    </div>
</div>

<style>
    .login-page {
        position: relative;
        min-height: 100vh;
        background:
            radial-gradient(circle at 12% 16%, rgba(191, 219, 254, 0.45) 0, transparent 36%),
            radial-gradient(circle at 86% 88%, rgba(147, 197, 253, 0.34) 0, transparent 34%),
            linear-gradient(135deg, #1d4ed8 0%, #2563eb 48%, #60a5fa 100%);
        font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 28px 16px;
        overflow: hidden;
    }

    .login-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.08));
        pointer-events: none;
    }

    .login-shell {
        position: relative;
        width: 100%;
        max-width: 460px;
    }

    .login-card {
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid #dbeafe;
        border-radius: 24px;
        padding: 28px 24px;
        box-shadow: 0 30px 60px rgba(15, 23, 42, 0.22);
        backdrop-filter: blur(10px);
    }

    .login-head {
        text-align: center;
        margin-bottom: 22px;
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

    .login-head h1 {
        margin: 0;
        color: #0f172a;
        font-size: 36px;
        line-height: 1.12;
        letter-spacing: -0.02em;
    }

    .login-head p {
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

    .alert p,
    .alert ul {
        margin: 0;
    }

    .alert ul {
        padding-left: 18px;
    }

    .alert li + li {
        margin-top: 4px;
    }

    .alert-success {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1e3a8a;
    }

    .alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .login-form {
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

    .remember-wrap {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #475569;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .submit-btn {
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff;
        font-size: 16px;
        font-weight: 800;
        padding: 12px 16px;
        cursor: pointer;
        box-shadow: 0 14px 24px rgba(37, 99, 235, 0.28);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .submit-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 18px 28px rgba(37, 99, 235, 0.34);
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        font-weight: 700;
        transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
    }

    .back-link.in-card {
        width: 100%;
        box-sizing: border-box;
        justify-content: center;
        margin-top: 4px;
        margin-bottom: 2px;
        color: #1d4ed8;
        background: #f8fbff;
        border: 1px solid #dbeafe;
        border-radius: 999px;
        padding: 8px 12px 8px 8px;
    }

    .back-link.in-card:hover {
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

    .register-link {
        margin: 2px 0 0;
        text-align: center;
        font-size: 14px;
        color: #64748b;
    }

    .register-link a {
        color: #1d4ed8;
        text-decoration: none;
        font-weight: 700;
    }

    .register-link a:hover {
        text-decoration: underline;
    }

    .quick-info {
        margin-top: 18px;
        border: 1px solid #dbeafe;
        background: #eff6ff;
        border-radius: 12px;
        padding: 14px;
        color: #1e3a8a;
        font-size: 13px;
        line-height: 1.55;
    }

    .quick-info p {
        margin: 0;
    }

    .quick-info p + p {
        margin-top: 4px;
    }

    .quick-title {
        font-size: 14px;
        font-weight: 800;
        color: #1e40af;
        margin-bottom: 6px;
    }

    @media (min-width: 768px) {
        .login-page {
            padding: 34px;
        }

        .login-card {
            padding: 34px 30px;
        }

        .login-head h1 {
            font-size: 40px;
        }
    }
</style>
@endsection