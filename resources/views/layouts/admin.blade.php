<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manggarsegersari')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-bg: #00703c;
            --sidebar-hover: #005c31;
            --sidebar-active: #f5b932;
            --sidebar-text: #ecfdf5;
        }
        
        body {
            background-color: #f2f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        @media (min-width: 768px) {
        .sidebar {
            position: fixed !important;
            top: 0;
            left: 0;
            width: 240px !important;
            height: 100vh;
            z-index: 1020;
        }

        .main-content {
            margin-left: 240px !important;
            width: calc(100% - 240px) !important;
        }
        }
        .sidebar {
            background-color: var(--sidebar-bg);
            color: #fff;
            padding: 0;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .sidebar-header {
           padding: 20px;
           border-bottom: 1px solid rgba(255, 255, 255, 0.16);
           text-align: center;
        }
        
        .sidebar-logo {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
        }
        
        .sidebar-logo-icon {
            background-color: transparent;
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
            overflow: hidden;
        }
        
        .sidebar-logo-text {
            text-align: left;
        }
        
        .sidebar-logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.12); /* bantu buang pinggiran/margin bawaan file PNG */
            display: block;
        }

        .sidebar-logo-text h5 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            white-space: nowrap;
        }
        
        .sidebar-logo-text small {
            color: var(--sidebar-text);
            font-size: 10.5px;
            white-space: nowrap;
        }
        
        .sidebar-menu {
            flex: 1 1 auto;
            padding: 14px 10px;
        }
        
        .sidebar-menu a {
            color: var(--sidebar-text);
            text-decoration: none;
            padding: 11px 13px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 8px;
            margin-bottom: 6px;
            transition: all 0.2s;
            font-size: 12.5px;
            white-space: nowrap;
        }
        
        .sidebar-menu a:hover {
            background-color: var(--sidebar-hover);
            color: #fff;
        }
        
        .sidebar-menu a.active {
            background-color: var(--sidebar-active);
            color: #000;
            font-weight: 600;
        }
        
        .sidebar-menu a i {
            font-size: 16px;
            flex-shrink: 0;
        }
        
        .sidebar-footer {
            margin-top: auto;
            width: 100%;
            padding: 16px 18px 20px;
            background-color: #005a2f;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            flex-shrink: 0;
        }
        
        .sidebar-footer .status-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            font-size: 10.5px;
            white-space: nowrap;
        }
        
        .sidebar-footer .status-info .label {
            color: var(--sidebar-text);
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .sidebar-footer .status-info .status {
            color: #bbf7d0;
        }
        
        .sidebar-footer .btn-logout {
            width: 100%;
            background-color: #e5e7eb;
            border: 1px solid #cbd5e1;
            color: #dc2626;
            padding: 8px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .sidebar-footer .btn-logout:hover { 
            background-color: var(--sidebar-active); 
            border-color: #eab308; 
            color: #b91c1c;
        }
        
        .topbar {
            background-color: #fff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .topbar-title h4 {
            margin: 0;
            font-weight: 600;
            color: #0f172a; 
        }
        
        .topbar-title small {
            color: #64748b;
            font-size: 12px;
        }
        
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 14px;
            border-radius: 999px;
            background-color: #fff;
            border: 1px solid #cbd5e1;
            white-space: nowrap;
        }
        
        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: var(--sidebar-active);
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
        }
        
        .user-info {
            line-height: 1.2;
        }
        
        .user-info .name {
            font-weight: 600;
            font-size: 13px;
            color: #0f172a;
        }
        
        .user-info .role {
            font-size: 11px;
            color: #6b7280;
        }
        
        .content-area {
            padding: 30px;
        }

        .toast-floating {
            position: fixed;
            top: 84px;
            right: 28px;
            z-index: 1080;
            min-width: 340px;
            max-width: 420px;
        }
        
        .toast-success-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #008a4b;
            border-radius: 12px;
            padding: 14px 16px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        
        .toast-success-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #dcfce7;
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 16px;
        }
        
        .toast-success-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
        }
        
        .toast-success-desc {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
            line-height: 1.35;
        }

    </style>
    @stack('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 sidebar">
                <div class="sidebar-header">
                    <div class="sidebar-logo">
                        <div class="sidebar-logo-icon">
                            <img src="{{ asset('images/LogoManggarSegerSari.png') }}"
                            alt="Logo Manggarsegersari"
                            style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                            <span style="display:none;">MSS</span>
                            </div>
                            <div class="sidebar-logo-text">
                                <h5>Manggarsegersari</h5>
                                <small>Gula Semut Cilongok</small>
                            </div>
                        </div>
                    </div>
                <div class="sidebar-menu">
                    <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') || request()->is('supervisor*') || request()->is('pengoven*') ? 'active' : '' }}">
                        <i class="bi bi-house-door-fill"></i> Beranda
                    </a>

                    @if(optional(Auth::user())->role === 'supervisor')
                        <a href="/produk" class="{{ request()->is('produk*') ? 'active' : '' }}">
                            <i class="bi bi-box-seam-fill"></i> Manajemen Stok
                        </a>
                        <a href="/po" class="{{ request()->is('po*') ? 'active' : '' }}">
                            <i class="bi bi-truck"></i> Pesanan &amp; PO Buyer
                        </a>
                        <a href="/mitra" class="{{ request()->is('mitra*') ? 'active' : '' }}">
                            <i class="bi bi-people-fill"></i> Administrasi &amp; Mitra
                        </a>
                    @else
                        <a href="/pengoven/rekap" class="{{ request()->is('pengoven/rekap*') ? 'active' : '' }}">
                            <i class="bi bi-fire"></i> Rekap Pengovenan
                        </a>
                        <a href="/pengoven/riwayat" class="{{ request()->is('pengoven/riwayat*') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i> Riwayat Input
                        </a>
                    @endif
                </div>

                <div class="sidebar-footer">
                    <div class="status-info">
                        <span class="label">KONEKSI SERVER</span>
                        <span class="status">Status Aktif</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </button>
                    </form>
                </div>
            </nav>

            <main class="col-md-10 main-content">
                <div class="topbar">
                    <div class="topbar-title">
                        <h4>@yield('page-title', 'Beranda')</h4>
                        <small>{{ now()->locale('id')->translatedFormat('l, d F Y') }} | Pabrik Cilongok</small>
                    </div>
                    <div class="topbar-actions">
                    @php
                        $user = Auth::user();
                        $rawName = trim($user->name ?? '');
                        $displayName = ($rawName === '' || strtolower($rawName) === 'supervisor') ? 'Mas Ade' : $rawName;
                        
                        $parts = preg_split('/\s+/', $displayName);
                        $inisial = strtoupper(
                            count($parts) >= 2
                                ? substr($parts[0], 0, 1) . substr($parts[1], 0, 1)
                                : substr($displayName, 0, 2)
                        );
                        
                        $roleLabel = match($user->role ?? null) {
                            'supervisor' => 'Mandor Operasional',
                            'pengoven'   => 'Pengoven',
                            default      => 'Staff',
                        };
                    @endphp
                    <div class="user-profile">
                        <div class="user-avatar">{{ $inisial }}</div>
                        <div class="user-info">
                            <div class="name">{{ $displayName }}</div>
                            <div class="role">{{ $roleLabel }}</div>
                        </div>
                        </div>
                    </div>
                </div>

                <div class="content-area">
                    @if(session('success'))
                    <div class="toast-floating" id="toastSuccess" role="alert">
                        <div class="toast-success-card">
                            <div class="toast-success-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="flex-grow-1">
                                    <div class="toast-success-title">Berhasil!</div>
                                    <div class="toast-success-desc">{{ session('success') }}</div>
                                </div>
                                <button type="button" class="btn-close" style="font-size: 11px;" aria-label="Tutup" onclick="document.getElementById('toastSuccess')?.remove()"></button>
                            </div>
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