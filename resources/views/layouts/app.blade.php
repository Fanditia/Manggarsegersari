<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') - Manggarsegersari</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --mass-green: #00703c;
            --mass-green-dark: #00582f;
            --mass-gold: #f5b932;
            --mass-bg: #eef6f4;
        }

        * { box-sizing: border-box; }

        body {
            display: flex;
            min-height: 100vh;
            margin: 0;
            background-color: var(--mass-bg);
            color: #1f2937;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            background-color: var(--mass-green);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 16px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
        }

        .brand img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            background: #111827;
        }

        .brand-text h2 {
            font-size: 15px;
            margin: 0;
            color: #facc15;
            font-weight: 700;
        }

        .brand-text p {
            font-size: 11px;
            margin: 0;
            color: #e5e7eb;
        }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 10px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links a:hover:not(.active) {
            background-color: rgba(255, 255, 255, 0.12);
        }

        .nav-links a.active {
            background-color: var(--mass-gold);
            color: #1f2937;
            font-weight: 600;
        }

        .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.18);
            padding-top: 14px;
        }

        .server-status {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #d1fae5;
            margin-bottom: 10px;
        }

        .btn-logout {
            width: 100%;
            padding: 9px 12px;
            border: none;
            border-radius: 8px;
            background-color: #e5e7eb;
            color: #dc2626;
            font-weight: 600;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 24px 32px;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .topbar h1 {
            font-size: 20px;
            margin: 0;
            font-weight: 700;
            color: #0f172a;
        }

        .topbar p {
            font-size: 12px;
            margin: 2px 0 0;
            color: #64748b;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff;
            padding: 6px 14px;
            border-radius: 999px;
            border: 1px solid #cbd5e1;
        }

        .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: var(--mass-gold);
            color: #1f2937;
            font-weight: 700;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-info strong {
            display: block;
            font-size: 12px;
            line-height: 1.2;
        }

        .user-info span {
            font-size: 10px;
            color: #16a34a;
        }
    </style>

    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <div>
            <div class="brand">
                <img src="{{ asset('images/logo-mass.png') }}" alt="Logo Manggarsegersari">
                <div class="brand-text">
                    <h2>Manggarsegersari</h2>
                    <p>Gula Semut Cilongok</p>
                </div>
            </div>

            <nav class="nav-links">
                <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
                    <i class="bi bi-house-door"></i>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('produk.index') }}" class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Manajemen Stok</span>
                </a>
                <a href="{{ route('kategori-transaksi.index') }}" class="{{ request()->routeIs('kategori-transaksi.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Pesanan &amp; PO Buyer</span>
                </a>
                <a href="{{ route('mitra.index') }}" class="{{ request()->routeIs('mitra.*') || request()->routeIs('pekerja.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Administrasi &amp; Mitra</span>
                </a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <div class="server-status">
                <span>KONEKSI SERVER</span>
                <span>Status Aktif</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div>
                <h1>@yield('header_title', 'Beranda')</h1>
                <p>{{ now()->translatedFormat('l, d F Y') }} | Pabrik Cilongok</p>
            </div>

            @php
                $user = auth()->user();
                $namaUser = $user?->name ?? 'Mas Ade';
                $inisial = collect(explode(' ', trim($namaUser)))->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
            @endphp
            <div class="user-pill">
                <div class="avatar">{{ $inisial ?: 'MA' }}</div>
                <div class="user-info">
                    <strong>{{ $namaUser }}</strong>
                    <span>{{ ucfirst($user?->role ?? 'Supervisor') }}</span>
                </div>
            </div>
        </header>

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
