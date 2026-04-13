@extends('layouts.app')

@section('title', 'Tambah Member')

@section('content')
<style>
    .member-page {
        max-width: 920px;
        margin: 0 auto;
    }

    .member-header {
        background: linear-gradient(135deg, #38bdf8, #2563eb);
        color: #ffffff;
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 22px;
        box-shadow: 0 12px 30px rgba(37, 99, 235, 0.25);
    }

    .member-header h1 {
        margin: 0;
        font-size: 30px;
        font-weight: 800;
    }

    .member-header p {
        margin: 6px 0 0;
        font-size: 14px;
        color: rgba(255, 255, 255, 0.9);
    }

    .member-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #dbeafe;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
        padding: 24px;
    }

    .member-form {
        display: grid;
        gap: 18px;
    }

    .form-group {
        display: grid;
        gap: 8px;
    }

    .form-label {
        font-size: 14px;
        font-weight: 700;
        color: #1f2937;
    }

    .form-input {
        width: 100%;
        border: 2px solid #dbeafe;
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 14px;
        transition: all 0.2s ease;
        outline: none;
        background: #f8fbff;
    }

    .form-input:focus {
        border-color: #38bdf8;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.15);
    }

    .form-hint {
        font-size: 12px;
        color: #64748b;
    }

    .actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 4px;
    }

    .btn {
        border: 0;
        border-radius: 10px;
        padding: 11px 16px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-primary {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.28);
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(37, 99, 235, 0.35);
    }

    .btn-soft {
        background: #ecfeff;
        color: #0f766e;
    }

    .btn-soft:hover {
        background: #cffafe;
    }

    @media (max-width: 768px) {
        .member-header h1 {
            font-size: 24px;
        }

        .member-card {
            padding: 18px;
        }

        .actions .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="member-page">
    <div class="member-header">
        <h1>Tambah Member Baru</h1>
        <p>Buat data member baru agar bisa langsung digunakan saat transaksi.</p>
    </div>

    <div class="member-card">
        <form method="POST" action="{{ route('officer.members.store') }}" class="member-form">
            @csrf

            <input type="hidden" name="from_purchase" value="{{ $fromPurchase ? 1 : 0 }}">

            <div class="form-group">
                <label for="name" class="form-label">Nama Member</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Budi Santoso"
                    class="form-input"
                    required
                >
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">No HP Member</label>
                <input
                    id="phone"
                    name="phone"
                    type="text"
                    value="{{ old('phone') }}"
                    placeholder="Contoh: 081234567890"
                    class="form-input"
                    required
                >
                <p class="form-hint">No HP harus unik dan dipakai saat transaksi member.</p>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Simpan Member</button>
                <a href="{{ route('officer.purchases.create') }}" class="btn btn-soft">Kembali ke Transaksi</a>
            </div>
        </form>
    </div>
</div>
@endsection
