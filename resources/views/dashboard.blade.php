@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .dashboard-header {
        margin-bottom: 32px;
    }

    .dashboard-title {
        font-size: 32px;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 8px;
    }

    .dashboard-subtitle {
        color: #6b7280;
        font-size: 15px;
    }

    .stat-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
        border-color: #d1d5db;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #3b82f6, #2563eb);
    }

    .stat-card.stat-green::before {
        background: linear-gradient(90deg, #10b981, #059669);
    }

    .stat-card.stat-yellow::before {
        background: linear-gradient(90deg, #f59e0b, #d97706);
    }

    .stat-card.stat-purple::before {
        background: linear-gradient(90deg, #8b5cf6, #7c3aed);
    }

    .stat-card-content {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .stat-card-text {
        flex: 1;
    }

    .stat-label {
        font-size: 13px;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 800;
        margin-top: 8px;
        color: #1f2937;
    }

    .stat-value.blue { color: #2563eb; }
    .stat-value.green { color: #10b981; }
    .stat-value.yellow { color: #f59e0b; }
    .stat-value.purple { color: #8b5cf6; }

    .stat-icon {
        font-size: 40px;
        opacity: 0.3;
    }

    .dashboard-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
        margin-top: 28px;
    }

    .section-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        border: 1px solid #e5e7eb;
    }

    .section-card.green {
        background: linear-gradient(135deg, #f0fdf4, #dcfce7);
        border-color: #86efac;
    }

    .section-card.blue {
        background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
        border-color: #7dd3fc;
    }

    .section-card.purple {
        background: linear-gradient(135deg, #faf5ff, #f3e8ff);
        border-color: #e9d5ff;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .quick-link {
        display: block;
        padding: 12px 16px;
        background: white;
        border-radius: 10px;
        text-decoration: none;
        color: #374151;
        font-weight: 500;
        margin-bottom: 8px;
        transition: all 0.2s ease;
        border: 1px solid transparent;
    }

    .quick-link:hover {
        background: #fafafa;
        border-color: #e5e7eb;
        transform: translateX(4px);
    }

    .quick-link:last-child {
        margin-bottom: 0;
    }

    .info-item {
        padding: 10px 0;
        font-size: 14px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #6b7280;
        font-weight: 600;
        margin-bottom: 2px;
    }

    .info-value {
        color: #1f2937;
    }

    .badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge.purple {
        background: #ede9fe;
        color: #6d28d9;
    }
</style>

<div class="dashboard-header">
    <h1 class="dashboard-title">
        @if(auth()->user()->isAdmin())
            📊 Dashboard Admin
        @elseif(auth()->user()->isOfficer())
            📈 Dashboard Petugas
        @else
            👋 Dashboard
        @endif
    </h1>
    <p class="dashboard-subtitle">Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong>!</p>
</div>

@if(auth()->user()->isAdmin())
    <!-- Admin Dashboard -->
    <div class="stat-cards">
        <div class="stat-card stat-blue">
            <div class="stat-card-content">
                <div class="stat-card-text">
                    <div class="stat-label">Total Produk</div>
                    <div class="stat-value blue">{{ $totalProducts ?? 0 }}</div>
                </div>
                <div class="stat-icon">📦</div>
            </div>
        </div>

        <div class="stat-card stat-green">
            <div class="stat-card-content">
                <div class="stat-card-text">
                    <div class="stat-label">Total Pengguna</div>
                    <div class="stat-value green">{{ $totalUsers ?? 0 }}</div>
                </div>
                <div class="stat-icon">👥</div>
            </div>
        </div>

        <div class="stat-card stat-yellow">
            <div class="stat-card-content">
                <div class="stat-card-text">
                    <div class="stat-label">Total Pembelian</div>
                    <div class="stat-value yellow">{{ $totalPurchases ?? 0 }}</div>
                </div>
                <div class="stat-icon">💳</div>
            </div>
        </div>

        <div class="stat-card stat-purple">
            <div class="stat-card-content">
                <div class="stat-card-text">
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value purple">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</div>
                </div>
                <div class="stat-icon">💰</div>
            </div>
        </div>
    </div>

    <div class="dashboard-section">
        <div class="section-card green">
            <div class="section-title">💹 Pendapatan Bulan Ini</div>
            <div style="font-size: 28px; font-weight: 800; color: #059669; margin-bottom: 8px;">
                Rp {{ number_format($purchasesThisMonth ?? 0, 0, ',', '.') }}
            </div>
            <div style="font-size: 13px; color: #6b7280;">
                Bulan {{ now()->locale('id')->monthName }}
            </div>
        </div>
    </div>

@elseif(auth()->user()->isOfficer())
    <!-- Officer Dashboard -->
    <div class="stat-cards">
        <div class="stat-card stat-blue">
            <div class="stat-card-content">
                <div class="stat-card-text">
                    <div class="stat-label">Pembelian Hari Ini</div>
                    <div class="stat-value blue">{{ $totalPurchases ?? 0 }}</div>
                </div>
                <div class="stat-icon">💳</div>
            </div>
        </div>

        <div class="stat-card stat-green">
            <div class="stat-card-content">
                <div class="stat-card-text">
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value green">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</div>
                </div>
                <div class="stat-icon">💰</div>
            </div>
        </div>

        <div class="stat-card stat-purple">
            <div class="stat-card-content">
                <div class="stat-card-text">
                    <div class="stat-label">Jam Kerja</div>
                    <div class="stat-value purple">{{ now()->format('H:i') }}</div>
                </div>
                <div class="stat-icon">⏰</div>
            </div>
        </div>
    </div>

    <div class="dashboard-section">
        <div class="section-card purple">
            <div class="section-title">ℹ️ Informasi Akun</div>
            <div>
                <div class="info-item">
                    <div class="info-label">Nama</div>
                    <div class="info-value">{{ auth()->user()->name }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ auth()->user()->email }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Role</div>
                    <div class="info-value"><span class="badge purple">{{ ucfirst(auth()->user()->role) }}</span></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Bergabung</div>
                    <div class="info-value">{{ auth()->user()->created_at->locale('id')->diffForHumans() }}</div>
                </div>
            </div>
        </div>
    </div>

@else
    <!-- Default Dashboard -->
    <div class="section-card blue" style="text-align: center; padding: 48px 24px;">
        <p style="font-size: 18px; color: #1f2937; font-weight: 600; margin-bottom: 8px;">Selamat datang di Kasir System!</p>
        <p style="color: #6b7280; font-size: 14px;">Status akun Anda sedang diproses. Hubungi admin untuk aktivasi.</p>
    </div>
@endif

@endsection