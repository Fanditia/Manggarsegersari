<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    {{-- Jangan pakai user-scalable=no: hasil usability test meminta halaman bisa di-zoom di HP --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manggarsegersari')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --mss-green: #016D38;
            --mss-green-hover: rgba(255, 255, 255, .12);
            --mss-accent: #F9C12E;
            --mss-accent-dark: #E5AC14;
            --mss-sidebar-text: #E6F2EA;
            --mss-page-bg: #EDF0F2;
            --mss-ink: #334155;
            --mss-muted: #64748B;
            --mss-soft: #EAEEF4;
            --mss-line: #E2E8F0;
        }

        body {
            background-color: var(--mss-page-bg);
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, sans-serif;
            color: var(--mss-ink);
        }

        /* ===== Sidebar ===== */
        .sidebar {
            background-color: var(--mss-green);
            color: #fff;
            padding: 0;
            display: flex;
            flex-direction: column;
        }
        @media (min-width: 768px) {
            .sidebar { position: sticky; top: 0; height: 100vh; }
        }
        .sidebar-header {
            padding: 22px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .sidebar-logo { display: flex; align-items: center; gap: 12px; }
        .sidebar-logo img { width: 48px; height: 48px; border-radius: 50%; object-fit: cover; background: #fff; }
        .sidebar-logo-text h5 { margin: 0; font-size: 17px; font-weight: 800; color: var(--mss-accent); line-height: 1.2; }
        .sidebar-logo-text small { color: var(--mss-sidebar-text); font-size: 12px; }
        .sidebar-toggle {
            border: 1px solid rgba(255, 255, 255, .5);
            background: transparent;
            color: #fff;
            border-radius: 8px;
            width: 44px; height: 44px;
            font-size: 22px;
        }

        .sidebar-menu { flex: 1; padding: 10px 18px; overflow-y: auto; }
        .sidebar-menu a {
            color: var(--mss-sidebar-text);
            text-decoration: none;
            padding: 13px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: background .15s;
            font-size: 15px;
            font-weight: 500;
            min-height: 44px; /* area sentuh minimal di HP */
        }
        .sidebar-menu a:hover { background-color: var(--mss-green-hover); color: #fff; }
        .sidebar-menu a.active { background-color: var(--mss-accent); color: #1F2937; font-weight: 700; }
        .sidebar-menu a i { font-size: 20px; }
        .sidebar-group-label {
            padding: 14px 18px 6px;
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .65);
        }
        .sidebar-divider { border-top: 1px solid rgba(255, 255, 255, .2); margin: 12px 8px 4px; }

        .sidebar-footer { padding: 18px 20px 22px; border-top: 1px solid rgba(255, 255, 255, .2); }
        .sidebar-footer .status-info {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 12px; font-size: 12px; color: var(--mss-sidebar-text);
        }
        .sidebar-footer .status-info .label { font-weight: 600; letter-spacing: .5px; }
        .sidebar-footer .btn-logout {
            width: 100%; min-height: 44px;
            background-color: #D0D8D2; border: 0; color: #DC2626;
            border-radius: 10px; font-size: 14px; font-weight: 600;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .sidebar-footer .btn-logout:hover { background-color: #fff; }

        /* ===== Topbar & konten ===== */
        .main-content { padding: 0; min-height: 100vh; }
        .topbar {
            background-color: #fff;
            padding: 16px 36px;
            display: flex; flex-wrap: wrap; gap: 12px;
            justify-content: space-between; align-items: center;
            border-bottom: 1px solid var(--mss-line);
        }
        .topbar-title h4 { margin: 0; font-size: 26px; font-weight: 700; color: var(--mss-ink); }
        .topbar-title small { color: #475569; font-size: 13px; }
        .topbar-actions { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
        .btn-download {
            background-color: #fff; border: 0; padding: 10px 18px; border-radius: 10px;
            font-size: 14px; font-weight: 600; color: var(--mss-ink); text-decoration: none;
            display: flex; align-items: center; gap: 8px; min-height: 44px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .12);
        }
        .btn-download:hover { background-color: #F8FAFC; color: var(--mss-ink); }
        .user-profile {
            display: flex; align-items: center; gap: 10px;
            padding: 6px 14px; border-radius: 999px; background-color: #F1F5F9;
        }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background-color: #F59E0B; color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 13px;
        }
        .user-info { line-height: 1.2; }
        .user-info .name { font-weight: 700; font-size: 13px; color: #1F2937; }
        .user-info .role { font-size: 11px; color: #15803D; }
        .content-area { padding: 32px 36px; }
        @media (max-width: 767.98px) {
            .topbar, .content-area { padding-left: 16px; padding-right: 16px; }
            .topbar-title h4 { font-size: 22px; }
        }

        /* ===== Gaya global: halaman master/CRUD ikut tampilan Figma tanpa mengubah tiap view ===== */
        .btn-primary { background-color: var(--mss-accent); border-color: var(--mss-accent); color: #1F2937; font-weight: 600; }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active { background-color: var(--mss-accent-dark) !important; border-color: var(--mss-accent-dark) !important; color: #1F2937 !important; }
        .btn-outline-primary { color: var(--mss-green); border-color: var(--mss-green); }
        .btn-outline-primary:hover { background-color: var(--mss-green); border-color: var(--mss-green); color: #fff; }
        .text-primary { color: var(--mss-green) !important; }
        .form-control:focus, .form-select:focus { border-color: var(--mss-green); box-shadow: 0 0 0 .2rem rgba(1, 109, 56, .15); }
        .card { border: 0; border-radius: 16px; box-shadow: 0 1px 3px rgba(15, 23, 42, .08); }
        .card-header { background: #fff; border-bottom: 1px solid var(--mss-line); border-radius: 16px 16px 0 0 !important; }
        .table thead th { background-color: #F8FAFC; color: var(--mss-ink); font-weight: 600; border-bottom: 1px solid var(--mss-line); }
        .table-responsive { border-radius: 12px; }
        .alert-success { background-color: #D1FAE5; border-color: #10B981; color: #065F46; }
        .alert-danger { background-color: #FEE2E2; border-color: #EF4444; color: #991B1B; }

        /* ===== Komponen siap pakai untuk halaman Figma (dipakai Kayla, Rakhi, Inggar) ===== */
        .welcome-banner { background: var(--mss-soft); border: 1px solid #D6DCE7; border-radius: 16px; padding: 24px 28px; }
        .stat-card { background: #fff; border-radius: 12px; padding: 16px 18px; height: 100%; }
        .stat-card .stat-label { font-size: 11px; letter-spacing: .06em; text-transform: uppercase; color: #475569; }
        .stat-card .stat-value { font-size: 30px; font-weight: 800; color: #0F172A; line-height: 1.2; }
        .stat-card .stat-unit { font-size: 15px; font-weight: 500; color: var(--mss-muted); }
        .panel { background: #fff; border-radius: 12px; padding: 20px; }
        .alert-soft { background: #FFC2A3; color: #7C2D12; border-radius: 8px; padding: 12px 14px; font-size: 13px; }
        .btn-accent { background: var(--mss-accent); color: #1F2937; border: 0; border-radius: 8px; font-weight: 600; padding: 10px 16px; min-height: 44px; }
        .btn-accent:hover { background: var(--mss-accent-dark); color: #1F2937; }
        .status-pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .status-menunggu { background: #FEF3C7; color: #92400E; }
        .status-terverifikasi { background: #DCFCE7; color: #166534; }
        .status-gagal { background: #FEE2E2; color: #991B1B; }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $user = Auth::user();
        $role = $user->role ?? null;
        $inisial = strtoupper(substr($user->name ?? 'G', 0, 2));
        $roleLabel = match($role) {
            'supervisor' => 'Supervisor',
            'pengoven'   => 'Pengoven',
            default      => 'Staff',
        };
    @endphp

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 sidebar">
                <div class="sidebar-header">
                    <div class="sidebar-logo">
                        <img src="{{ asset('images/LogoManggarSegerSari.png') }}" alt="Logo Manggarsegersari">
                        <div class="sidebar-logo-text">
                            <h5>Manggarsegersari</h5>
                            <small>Gula Semut Cilongok</small>
                        </div>
                    </div>
                    {{-- Tombol menu hanya muncul di layar HP --}}
                    <button class="sidebar-toggle d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Buka menu">
                        <i class="bi bi-list"></i>
                    </button>
                </div>

                <div id="sidebarMenu" class="collapse d-md-flex flex-column flex-grow-1" style="min-height:0;">
                    <div class="sidebar-menu">
                        <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard*') || request()->is('supervisor*') || request()->is('pengoven*') ? 'active' : '' }}">
                            <i class="bi bi-house-door-fill"></i> Beranda
                        </a>

                        @if($role === 'supervisor')
                            {{-- MENU UTAMA: CRUD utama (diisi pemilik masing-masing; tampil otomatis setelah route-nya ada) --}}
                            @if(Route::has('production-stocks.index'))
                                <a href="{{ route('production-stocks.index') }}" class="{{ request()->is('production-stocks*') ? 'active' : '' }}">
                                    <i class="bi bi-box-seam"></i> Manajemen Stok
                                </a>
                            @endif

                            @if(Route::has('purchase-orders.index'))
                                <a href="{{ route('purchase-orders.index') }}" class="{{ request()->is('purchase-orders*') ? 'active' : '' }}">
                                    <i class="bi bi-bar-chart"></i> Pesanan &amp; PO Buyer
                                </a>
                            @endif

                            {{-- Administrasi & Mitra = Rekap Gaji & Output Pekerja (CRUD Fandi) --}}
                            @if(Route::has('output-pekerja.index'))
                                <a href="{{ route('output-pekerja.index') }}" class="{{ request()->is('output-pekerja*') ? 'active' : '' }}">
                                    <i class="bi bi-people"></i> Administrasi &amp; Mitra
                                </a>
                            @endif

                            @if(Route::has('transaksi-keuangan.index'))
                                <a href="{{ route('transaksi-keuangan.index') }}" class="{{ request()->is('transaksi-keuangan*') ? 'active' : '' }}">
                                    <i class="bi bi-cash-stack"></i> Catatan Transaksi
                                </a>
                            @endif
                        @endif

                        @if(in_array($role, ['supervisor', 'pengoven'], true) && Route::has('hasil-oven.index'))
                            <a href="{{ route('hasil-oven.index') }}" class="{{ request()->is('hasil-oven*') ? 'active' : '' }}">
                                <i class="bi bi-fire"></i> Rekap Pengovenan
                            </a>
                        @endif

                        @if($role === 'supervisor')
                            <div class="sidebar-divider"></div>
                            <div class="sidebar-group-label">Master Data</div>

                            <a href="{{ route('produk.index') }}" class="{{ request()->is('produk*') ? 'active' : '' }}">
                                <i class="bi bi-tags"></i> Varian Produk
                            </a>
                            <a href="{{ route('pekerja.index') }}" class="{{ request()->is('pekerja*') ? 'active' : '' }}">
                                <i class="bi bi-person-badge"></i> Data Pekerja
                            </a>
                            <a href="{{ route('mitra.index') }}" class="{{ request()->is('mitra*') ? 'active' : '' }}">
                                <i class="bi bi-people-fill"></i> Mitra
                            </a>
                            @if(Route::has('kategori_transaksi.index') || Route::has('kategori-transaksi.index'))
                                <a href="{{ url('kategori-transaksi') }}" class="{{ request()->is('kategori-transaksi*') ? 'active' : '' }}">
                                    <i class="bi bi-folder"></i> Kategori Transaksi
                                </a>
                            @endif
                        @endif
                    </div>

                    <div class="sidebar-footer">
                        <div class="status-info">
                            <span class="label">KONEKSI SERVER</span>
                            <span>Status Aktif</span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn-logout">
                                <i class="bi bi-box-arrow-right"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 main-content">
                <div class="topbar">
                    <div class="topbar-title">
                        <h4>@yield('page-title', 'Beranda')</h4>
                        <small>{{ now()->translatedFormat('l, d F Y') }} | Pabrik Cilongok</small>
                    </div>
                    <div class="topbar-actions">
                        <a href="#" class="btn-download">
                            <i class="bi bi-download"></i> Unduh laporan Pdf/Excel
                        </a>
                        <div class="user-profile">
                            <div class="user-avatar">{{ $inisial }}</div>
                            <div class="user-info">
                                <div class="name">{{ $user->name ?? 'Guest' }}</div>
                                <div class="role">{{ $roleLabel }}</div>
                            </div>
                            <i class="bi bi-chevron-down text-secondary"></i>
                        </div>
                    </div>
                </div>

                <div class="content-area">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>