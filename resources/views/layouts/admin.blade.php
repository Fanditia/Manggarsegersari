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
    @media (max-width: 991.98px) {
        .topbar, .content-area { padding-left: 20px; padding-right: 20px; }
    }
    @media (max-width: 767.98px) {
        .sidebar { min-height: auto; }
        .sidebar-header { padding: 12px 16px; }
        .sidebar-menu { padding: 8px 12px; }
        .topbar-actions { width: 100%; justify-content: space-between; }
        .btn-download { flex: 1; justify-content: center; }
        .seg { width: 100%; }
        .seg a { flex: 1; justify-content: center; }
        .panel form .form-control, .panel form .form-select { width: 100% !important; }
        .mitra-card { flex-direction: column; align-items: flex-start; }
        .table-responsive { -webkit-overflow-scrolling: touch; }
        .table th, .table td { white-space: nowrap; }
    }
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
        .sidebar-logo img { width: 48px; height: 48px; object-fit: contain; background: transparent; border-radius: 0; }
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

    
    /*Toast Notif*/
    .toast-container {
        position: fixed;
        top: 24px;
        right: 24px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 12px;
        max-width: 400px;
    }

    .toast {
        background: #fff;
        border-left: 4px solid #10B981;
        border-radius: 8px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        padding: 16px 20px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        animation: slideInRight 0.3s ease-out;
        transition: all 0.3s ease;
    }

    .toast.hiding {
        opacity: 0;
        transform: translateX(100%);
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100%);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .toast-icon {
        width: 32px;
        height: 32px;
        background: #D1FAE5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .toast-icon i {
        color: #059669;
        font-size: 16px;
    }

    .toast-content {
        flex: 1;
    }

    .toast-title {
        font-weight: 700;
        font-size: 14px;
        color: #1F2937;
        margin-bottom: 4px;
    }

    .toast-message {
        font-size: 13px;
        color: #6B7280;
        line-height: 1.4;
    }

    .toast-close {
        background: none;
        border: none;
        color: #9CA3AF;
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
        transition: color 0.2s;
        flex-shrink: 0;
    }

    .toast-close:hover {
        color: #4B5563;
    }

    .toast-close i {
        font-size: 16px;
    }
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
                        <a href="{{ route('dashboard') }}"
                        class="{{ request()->is('dashboard*') || request()->is('supervisor*') ? 'active' : '' }}">
                            <i class="bi bi-house-door-fill"></i> Beranda
                        </a>

                        @if(Route::has('produksi-stok.index'))
                            <a href="{{ route('produksi-stok.index') }}"
                            class="{{ request()->is('produksi-stok*') ? 'active' : '' }}">
                                <i class="bi bi-box-seam-fill"></i> Manajemen Stok
                            </a>
                        @endif

                        @if(Route::has('purchase-orders.index'))
                            <a href="{{ route('purchase-orders.index') }}"
                            class="{{ request()->is('purchase-orders*') ? 'active' : '' }}">
                                <i class="bi bi-truck"></i> Pesanan &amp; PO Buyer
                            </a>
                        @endif

                        <a href="{{ route('output-pekerja.index') }}"
                        class="{{ request()->is('output-pekerja*') || request()->is('pekerja*') || request()->is('mitra*') ? 'active' : '' }}">
                            <i class="bi bi-people-fill"></i> Administrasi &amp; Mitra
                        </a>
                    </div>

                    <div class="sidebar-footer">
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

                <div class="toast-container" id="toastContainer"></div>
                <div class="content-area">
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
<script>
function showToast(title, message, duration = 4000) {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.innerHTML = `
        <div class="toast-icon">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <div class="toast-content">
            <div class="toast-title">${title}</div>
            <div class="toast-message">${message}</div>
        </div>
        <button class="toast-close" onclick="closeToast(this)">
            <i class="bi bi-x"></i>
        </button>
    `;
    container.appendChild(toast);
    
    if (duration > 0) {
        setTimeout(() => {
            closeToast(toast.querySelector('.toast-close'));
        }, duration);
    }
}

function closeToast(button) {
    const toast = button.closest('.toast');
    if (toast) {
        toast.classList.add('hiding');
        setTimeout(() => {
            toast.remove();
        }, 300);
    }
}
@if(session('success'))
document.addEventListener('DOMContentLoaded', function() {
    showToast('Berhasil!', '{{ session('success') }}');
});
@endif

@if(session('error'))
document.addEventListener('DOMContentLoaded', function() {
    showToast('Gagal!', '{{ session('error') }}', 5000);
});
@endif
</script>
</body>
</html>