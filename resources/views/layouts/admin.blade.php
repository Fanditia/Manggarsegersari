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
            --sidebar-bg: #1a1a1a;
            --sidebar-hover: #2d2d2d;
            --sidebar-active: #f59e0b;
            --sidebar-text: #d1d5db;
        }
        
        body {
            background-color: #f3f4f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            background-color: var(--sidebar-bg);
            min-height: 100vh;
            color: white;
            padding: 0;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid #374151;
            text-align: center;
        }
        
        .sidebar-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 5px;
        }
        
        .sidebar-logo-icon {
            background-color: var(--sidebar-active);
            color: #000;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }
        
        .sidebar-logo-text {
            text-align: left;
        }
        
        .sidebar-logo-text h5 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
            color: white;
        }
        
        .sidebar-logo-text small {
            color: var(--sidebar-text);
            font-size: 11px;
        }
        
        .sidebar-menu {
            flex: 1;
            padding: 15px 10px;
        }
        
        .sidebar-menu a {
            color: var(--sidebar-text);
            text-decoration: none;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.2s;
            font-size: 14px;
        }
        
        .sidebar-menu a:hover {
            background-color: var(--sidebar-hover);
            color: white;
        }
        
        .sidebar-menu a.active {
            background-color: var(--sidebar-active);
            color: #000;
            font-weight: 600;
        }
        
        .sidebar-menu a i {
            font-size: 18px;
        }
        
        .sidebar-footer {
            padding: 15px 20px;
            border-top: 1px solid #374151;
            background-color: #111827;
        }
        
        .sidebar-footer .status-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            font-size: 12px;
        }
        
        .sidebar-footer .status-info .label {
            color: var(--sidebar-text);
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .sidebar-footer .status-info .status {
            color: #10b981;
        }
        
        .sidebar-footer .btn-logout {
            width: 100%;
            background-color: transparent;
            border: 1px solid #ef4444;
            color: #ef4444;
            padding: 8px;
            border-radius: 6px;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .sidebar-footer .btn-logout:hover {
            background-color: #ef4444;
            color: white;
        }
        
        .main-content {
            padding: 0;
            min-height: 100vh;
        }
        
        .topbar {
            background-color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .topbar-title h4 {
            margin: 0;
            font-weight: 600;
            color: #1f2937;
        }
        
        .topbar-title small {
            color: #6b7280;
            font-size: 12px;
        }
        
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .btn-download {
            background-color: white;
            border: 1px solid #d1d5db;
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #374151;
            text-decoration: none;
        }
        
        .btn-download:hover {
            background-color: #f9fafb;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 15px;
            border-radius: 20px;
            background-color: #f3f4f6;
            cursor: pointer;
        }
        
        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: var(--sidebar-active);
            color: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }
        
        .user-info {
            line-height: 1.2;
        }
        
        .user-info .name {
            font-weight: 600;
            font-size: 13px;
            color: #1f2937;
        }
        
        .user-info .role {
            font-size: 11px;
            color: #6b7280;
        }
        
        .content-area {
            padding: 30px;
        }
        
        .alert-success {
            background-color: #d1fae5;
            border-color: #10b981;
            color: #065f46;
        }
        
        .alert-danger {
            background-colo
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
</body>
</html>r: #fee2e2;
            border-color: #ef4444;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 sidebar">
                <div class="sidebar-header">
                    <div class="sidebar-logo">
                        <div class="sidebar-logo-icon">MSS</div>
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

                    @if(Auth::user()->role === 'supervisor')
                        <a href="/produk" class="{{ request()->is('produk*') ? 'active' : '' }}">
                            <i class="bi bi-box-seam-fill"></i> Manajemen Stok
                        </a>
                        <a href="/po" class="{{ request()->is('po*') ? 'active' : '' }}">
                            <i class="bi bi-truck"></i> Pesanan & PO Buyer
                        </a>
                        <a href="/mitra" class="{{ request()->is('mitra*') ? 'active' : '' }}">
                            <i class="bi bi-people-fill"></i> Administrasi & Mitra
                        </a>
                        <a href="/pekerja" class="{{ request()->is('pekerja*') ? 'active' : '' }}">
                            <i class="bi bi-person-badge-fill"></i> Data Pekerja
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

            <!-- Main Content -->
            <main class="col-md-10 main-content">
                <!-- Topbar -->
                <div class="topbar">
                    <div class="topbar-title">
                        <h4>@yield('page-title', 'Beranda')</h4>
                        <small>{{ now()->translatedFormat('l, d F Y') }} | Pabrik Cilongok </small>
                    </div>
                    <div class="topbar-actions">
                        <a href="#" class="btn-download">
                            <i class="bi bi-download"></i> Unduh laporan Pdf/Excel
                        </a>
                        @php
                            $user = Auth::user();
                            $inisial = strtoupper(substr($user->name ?? 'G', 0, 2));
                            $roleLabel = match($user->role ?? null) {
                                'supervisor' => 'Supervisor',
                                'pengoven'   => 'Pengoven',
                                default      => 'Staff',
                            };
                        @endphp
                        <div class="user-profile">
                            <div class="user-avatar">{{ $inisial }}</div>
                            <div class="user-info">
                                <div class="name">{{ $user->name ?? 'Guest' }}</div>
                                <div class="role">{{ $roleLabel }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="content-area">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    