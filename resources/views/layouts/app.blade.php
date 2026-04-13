<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kasir System')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            background: #f0f5ff;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 40;
            border-bottom: 1px solid #e2e8f0;
        }

        .navbar-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px;
        }

        .brand {
            font-size: 26px;
            font-weight: 800;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-weight: 600;
            color: #1f2937;
            font-size: 14px;
        }

        .user-role {
            color: #6b7280;
            font-size: 12px;
            margin-top: 2px;
        }

        .logout-btn {
            padding: 8px 16px;
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.2s;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        .container {
            display: flex;
            min-height: calc(100vh - 70px);
        }

        .sidebar {
            width: 280px;
            background: white;
            color: #374151;
            box-shadow: 2px 0 12px rgba(0, 0, 0, 0.08);
            overflow-y: auto;
            flex-shrink: 0;
            border-right: 1px solid #e5e7eb;
        }

        .sidebar-nav {
            padding: 20px 0;
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 18px;
            color: #374151;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
            margin: 6px 12px;
            border-radius: 10px;
            position: relative;
        }

        .sidebar-item:hover {
            background: #f3f4f6;
            transform: translateX(4px);
            color: #1f2937;
        }

        .sidebar-item.active {
            background: linear-gradient(90deg, #3b82f6, #2563eb);
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            font-weight: 700;
        }

        .sidebar-item .icon {
            font-size: 20px;
            min-width: 24px;
        }

        .sidebar-section {
            padding: 16px 18px 8px;
            color: #9ca3af;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-top: 12px;
        }

        .sidebar-divider {
            height: 1px;
            background: #e5e7eb;
            margin: 12px 0;
        }

        .main-content {
            flex: 1;
            padding: 32px;
            overflow-y: auto;
        }

        .alert {
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 18px;
            font-size: 14px;
            border-left: 4px solid;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .alert ul { margin: 8px 0 0; padding-left: 20px; }
        .alert li { margin-top: 4px; }

        .alert-error {
            background: #fef2f2;
            border-left-color: #ef4444;
            color: #7f1d1d;
        }

        .alert-success {
            background: #f0fdf4;
            border-left-color: #22c55e;
            color: #166534;
        }

        .alert-close {
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
            color: inherit;
            font-weight: bold;
            flex-shrink: 0;
            padding: 0;
        }



        @media (max-width: 768px) {
            .sidebar { width: 250px; }
            .main-content { padding: 20px; }
            .navbar-content { padding: 0 16px; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-content">
            <div class="brand">Kasir System</div>
            <div class="user-menu">
                @auth
                    <div class="user-info">
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container">
        <!-- Sidebar -->
        @auth
        <aside class="sidebar">
            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="icon">📊</span>
                    <span>Dashboard</span>
                </a>

                @if(auth()->user()->isAdmin())
                    <div class="sidebar-divider" style="margin-top: 20px;"></div>
                    <div class="sidebar-section">Admin Menu</div>
                    
                    <a href="{{ route('admin.products.index') }}" class="sidebar-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <span class="icon">📦</span>
                        <span>Produk</span>
                    </a>
                    
                    <a href="{{ route('admin.purchases.index') }}" class="sidebar-item {{ request()->routeIs('admin.purchases.*') ? 'active' : '' }}">
                        <span class="icon">💳</span>
                        <span>Pembelian</span>
                    </a>
                    
                    <a href="{{ route('admin.users.index') }}" class="sidebar-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <span class="icon">👥</span>
                        <span>Pengguna</span>
                    </a>
                @endif

                @if(auth()->user()->isOfficer())
                    <div class="sidebar-divider" style="margin-top: 20px;"></div>
                    <div class="sidebar-section">Petugas Menu</div>
                    
                    <a href="{{ route('officer.products.index') }}" class="sidebar-item {{ request()->routeIs('officer.products.*') ? 'active' : '' }}">
                        <span class="icon">📦</span>
                        <span>Produk</span>
                    </a>
                    
                    <a href="{{ route('officer.purchases.index') }}" class="sidebar-item {{ request()->routeIs('officer.purchases.*') ? 'active' : '' }}">
                        <span class="icon">💳</span>
                        <span>Pembelian</span>
                    </a>
                @endif
            </nav>
        </aside>
        @endauth

        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Alert Messages -->
            @if($errors->any())
                <div class="alert alert-error" role="alert">
                    <div>
                        <strong>❌ Terjadi Kesalahan</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button class="alert-close" onclick="this.parentElement.style.display='none';">×</button>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    <div>
                        <strong>✅ Sukses</strong><br>
                        {{ session('success') }}
                    </div>
                    <button class="alert-close" onclick="this.parentElement.style.display='none';">×</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error" role="alert">
                    <div>
                        <strong>❌ Error</strong><br>
                        {{ session('error') }}
                    </div>
                    <button class="alert-close" onclick="this.parentElement.style.display='none';">×</button>
                </div>
            @endif

            <!-- Page Content -->
            @yield('content')
        </main>
    </div>


</body>
</html>