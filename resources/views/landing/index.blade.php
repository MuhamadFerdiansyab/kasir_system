@extends('layouts.guest')

@section('title', 'Kasir System')

@section('content')
<div class="landing-page">

    <!-- HEADER -->
    <header class="landing-header">
        <div class="landing-container header-inner">
            <div class="brand-text">KasirSystem</div>

            @auth
                <div>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline">Logout</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
            @endauth
        </div>
    </header>

    <!-- HERO -->
    <section class="hero-section landing-container">
        <h1 class="hero-title">
            Kelola Toko Jadi <span>Lebih Mudah</span>
        </h1>

        <p class="hero-desc">
            Aplikasi kasir sederhana untuk mengelola transaksi, stok, dan laporan dengan cepat.
        </p>

        @guest
            <div class="hero-actions">
                <a href="{{ route('login') }}" class="btn btn-primary">Mulai</a>
                <a href="{{ route('register') }}" class="btn btn-outline">Daftar</a>
            </div>
        @else
            <div class="hero-actions">
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
            </div>
        @endguest
    </section>

    <!-- FEATURES -->
    <section class="features-section">
        <div class="landing-container">
            <h2 class="features-title">Fitur Utama</h2>

            <div class="features-grid">
                <div class="feature-card">
                    <h3>Transaksi Cepat</h3>
                    <p>Proses pembayaran lebih cepat dan efisien.</p>
                </div>

                <div class="feature-card">
                    <h3>Manajemen Stok</h3>
                    <p>Kontrol stok barang secara mudah dan real-time.</p>
                </div>

                <div class="feature-card">
                    <h3>Laporan</h3>
                    <p>Lihat laporan penjualan kapan saja.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="landing-container">
            <p>© {{ date('Y') }} KasirSystem</p>
        </div>
    </footer>

</div>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f8fafc;
        color: #1e293b;
    }

    .landing-container {
        max-width: 1000px;
        margin: auto;
        padding: 20px;
    }

    /* HEADER */
    .landing-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
    }

    .header-inner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        height: 60px;
    }

    .brand-text {
        font-size: 20px;
        font-weight: bold;
        color: #2563eb;
    }

    /* BUTTON */
    .btn {
        padding: 8px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        margin-left: 5px;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-outline {
        border: 1px solid #2563eb;
        color: #2563eb;
        background: white;
    }

    /* HERO */
    .hero-section {
        text-align: center;
        padding: 60px 20px;
    }

    .hero-title {
        font-size: 34px;
        margin: 0;
    }

    .hero-title span {
        color: #2563eb;
    }

    .hero-desc {
        margin-top: 10px;
        color: #64748b;
    }

    .hero-actions {
        margin-top: 20px;
    }

    /* FEATURES */
    .features-section {
        background: white;
        padding: 50px 0;
        border-top: 1px solid #e5e7eb;
    }

    .features-title {
        text-align: center;
        margin-bottom: 30px;
        font-size: 22px;
    }

    .features-grid {
        display: grid;
        gap: 20px;
    }

    .feature-card {
        border: 1px solid #e5e7eb;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
    }

    /* FOOTER */
    .site-footer {
        text-align: center;
        padding: 20px;
        background: #f1f5f9;
        margin-top: 40px;
        font-size: 14px;
        color: #64748b;
    }

    @media (min-width: 768px) {
        .features-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .hero-title {
            font-size: 40px;
        }
    }
</style>
@endsection