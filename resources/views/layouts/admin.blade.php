<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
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

        .sidebar { background-color: var(--mss-green); color: #fff; padding: 0; display: flex; flex-direction: column; }
        @media (min-width: 768px) { .sidebar { position: sticky; top: 0; height: 100vh; } }
        .sidebar-header { padding: 22px 20px; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .sidebar-logo { display: flex; align-items: center; gap: 12px; }
        .sidebar-logo img { width: 48px; height: 48px; object-fit: contain; background: transparent; border-radius: 0; }
        .sidebar-logo-text h5 { margin: 0; font-size: 17px; font-weight: 800; color: var(--mss-accent); line-height: 1.2; }
        .sidebar-logo-text small { color: var(--mss-sidebar-text); font-size: 12px; }
        .sidebar-toggle { border: 1px solid rgba(255,255,255,.5); background: transparent; color: #fff; border-radius: 8px; width: 44px; height: 44px; font-size: 22px; }
        .sidebar-menu { flex: 1; padding: 10px 18px; overflow-y: auto; }
        .sidebar-menu a { color: var(--mss-sidebar-text); text-decoration: none; padding: 13px 18px; display: flex; align-items: center; gap: 14px; border-radius: 12px; margin-bottom: 8px; transition: background .15s; font-size: 15px; font-weight: 500; min-height: 44px; }
        .sidebar-menu a:hover { background-color: var(--mss-green-hover); color: #fff; }
        .sidebar-menu a.active { background-color: var(--mss-accent); color: #1F2937; font-weight: 700; }
        .sidebar-menu a i { font-size: 20px; }
        .sidebar-group-label { padding: 14px 18px 6px; font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: rgba(255,255,255,.65); }
        .sidebar-divider { border-top: 1px solid rgba(255,255,255,.2); margin: 12px 8px 4px; }
        .sidebar-footer { padding: 18px 20px 22px; border-top: 1px solid rgba(255,255,255,.2); }
        .sidebar-footer .status-info { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; font-size: 12px; color: var(--mss-sidebar-text); }
        .sidebar-footer .status-info .label { font-weight: 600; letter-spacing: .5px; }
        .sidebar-footer .btn-logout { width: 100%; min-height: 44px; background-color: #D0D8D2; border: 0; color: #DC2626; border-radius: 10px; font-size: 14px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 8px; cursor: pointer; }
        .sidebar-footer .btn-logout:hover { background-color: #fff; }

        .main-content { padding: 0; min-height: 100vh; }
        .topbar { background-color: #fff; padding: 16px 36px; display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--mss-line); }
        .topbar-title h4 { margin: 0; font-size: 26px; font-weight: 700; color: var(--mss-ink); }
        .topbar-title small { color: #475569; font-size: 13px; }
        .topbar-actions { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
        .btn-download { background-color: #fff; border: 0; padding: 10px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; color: var(--mss-ink); text-decoration: none; display: flex; align-items: center; gap: 8px; min-height: 44px; box-shadow: 0 2px 8px rgba(15,23,42,.12); }
        .btn-download:hover { background-color: #F8FAFC; color: var(--mss-ink); }
        .user-profile { display: flex; align-items: center; gap: 10px; padding: 6px 14px; border-radius: 999px; background-color: #F1F5F9; }
        .user-avatar { width: 36px; height: 36px; border-radius: 50%; background-color: #F59E0B; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; }
        .user-info { line-height: 1.2; }
        .user-info .name { font-weight: 700; font-size: 13px; color: #1F2937; }
        .user-info .role { font-size: 11px; color: #15803D; }
        .content-area { padding: 32px 36px; }
        @media (max-width: 767.98px) { .topbar, .content-area { padding-left: 16px; padding-right: 16px; } .topbar-title h4 { font-size: 22px; } }

        .btn-primary { background-color: var(--mss-accent); border-color: var(--mss-accent); color: #1F2937; font-weight: 600; }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active { background-color: var(--mss-accent-dark) !important; border-color: var(--mss-accent-dark) !important; color: #1F2937 !important; }
        .btn-outline-primary { color: var(--mss-green); border-color: var(--mss-green); }
        .btn-outline-primary:hover { background-color: var(--mss-green); border-color: var(--mss-green); color: #fff; }
        .text-primary { color: var(--mss-green) !important; }
        .form-control:focus, .form-select:focus { border-color: var(--mss-green); box-shadow: 0 0 0 .2rem rgba(1,109,56,.15); }
        .card { border: 0; border-radius: 16px; box-shadow: 0 1px 3px rgba(15,23,42,.08); }
        .card-header { background: #fff; border-bottom: 1px solid var(--mss-line); border-radius: 16px 16px 0 0 !important; }
        .table thead th { background-color: #F8FAFC; color: var(--mss-ink); font-weight: 600; border-bottom: 1px solid var(--mss-line); }
        .table-responsive { border-radius: 12px; }
        .alert-success { background-color: #D1FAE5; border-color: #10B981; color: #065F46; }
        .alert-danger { background-color: #FEE2E2; border-color: #EF4444; color: #991B1B; }

        .welcome-banner { background: var(--mss-soft); border: 1px solid #D6DCE7; border-radius: 16px; padding: 24px 28px; }
        .panel { background: #fff; border-radius: 12px; padding: 20px; }
        .alert-soft { background: #FFC2A3; color: #7C2D12; border-radius: 8px; padding: 12px 14px; font-size: 13px; }
        .btn-accent { background: var(--mss-accent); color: #1F2937; border: 0; border-radius: 8px; font-weight: 600; padding: 10px 16px; min-height: 44px; }
        .btn-accent:hover { background: var(--mss-accent-dark); color: #1F2937; }
        .status-pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .status-menunggu { background: #FEF3C7; color: #92400E; }
        .status-terverifikasi { background: #DCFCE7; color: #166534; }
        .status-gagal { background: #FEE2E2; color: #991B1B; }

        /* ===== M4: Kartu Statistik ===== */
        .stat-card { background: #fff; border-radius: 12px; padding: 24px 28px; height: 100%; border: 1px solid #E5E7EB; }
        .stat-card .stat-label { font-size: 11px; letter-spacing: .08em; text-transform: uppercase; color: #6B7280; font-weight: 600; margin-bottom: 8px; }
        .stat-card .stat-value { font-size: 36px; font-weight: 800; color: #111827; line-height: 1.1; margin-bottom: 4px; }
        .stat-card .stat-unit { font-size: 16px; font-weight: 500; color: #6B7280; }
        .stat-card small { font-size: 13px; color: #9CA3AF; }

        /* ===== M4: Modal Custom ===== */
        .mss-modal-backdrop { position: fixed; inset: 0; background: rgba(15,23,42,.5); backdrop-filter: blur(4px); z-index: 1070; display: none; align-items: center; justify-content: center; padding: 16px; }
        .mss-modal-backdrop.show { display: flex; }
        .mss-modal-box { background: #fff; border-radius: 16px; box-shadow: 0 20px 50px rgba(15,23,42,.25); width: 100%; max-width: 460px; padding: 28px; }
        .mss-modal-box .mss-icon { width: 56px; height: 56px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 28px; }
        .mss-modal-box .mss-icon.warn { background: #FDBA74; color: #fff; }
        .mss-modal-box .mss-icon.danger { background: #DC2626; color: #fff; }
        .mss-modal-box .mss-icon.success { background: #16A34A; color: #fff; }
        .mss-modal-box .mss-icon.alert { background: #FEE2E2; color: #DC2626; }
        .mss-modal-box h5 { font-size: 18px; font-weight: 700; color: #1F2937; margin: 0 0 8px; }
        .mss-modal-box p { font-size: 14px; color: #64748B; margin: 0 0 20px; line-height: 1.5; }
        .mss-modal-box .mss-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; padding-top: 16px; border-top: 1px solid #E2E8F0; }
        .mss-modal-box .btn-mss { padding: 10px 20px; border-radius: 10px; font-size: 14px; font-weight: 600; min-height: 44px; cursor: pointer; border: 1px solid #D1D5DB; background: #fff; color: #374151; }
        .mss-modal-box .btn-mss:hover { background: #F9FAFB; }
        .mss-modal-box .btn-mss-primary { background: var(--mss-accent); color: #1F2937; border-color: var(--mss-accent); }
        .mss-modal-box .btn-mss-primary:hover { background: var(--mss-accent-dark); }
        .mss-modal-box .btn-mss-danger { background: #DC2626; color: #fff; border-color: #DC2626; }
        .mss-modal-box .btn-mss-danger:hover { background: #B91C1C; }

        /* ===== M4: Toast Melayang ===== */
        .mss-toast { position: fixed; top: 24px; right: 24px; z-index: 1080; min-width: 320px; max-width: 400px; background: #fff; border-left: 4px solid #10B981; border-radius: 12px; box-shadow: 0 12px 28px rgba(15,23,42,.18); padding: 16px 20px; display: none; align-items: flex-start; gap: 12px; animation: mssSlideIn .3s ease; }
        .mss-toast.show { display: flex; }
        @keyframes mssSlideIn { from { opacity: 0; transform: translateX(30px); } to { opacity: 1; transform: translateX(0); } }
        .mss-toast .mss-toast-icon { width: 32px; height: 32px; border-radius: 50%; background: #D1FAE5; color: #059669; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 16px; }
        .mss-toast .mss-toast-content { flex: 1; }
        .mss-toast .mss-toast-title { font-weight: 700; font-size: 14px; color: #1F2937; margin: 0 0 2px; }
        .mss-toast .mss-toast-msg { font-size: 13px; color: #64748B; margin: 0; }
        .mss-toast .mss-toast-close { background: none; border: none; color: #9CA3AF; font-size: 20px; cursor: pointer; padding: 0; line-height: 1; }
        .mss-toast .mss-toast-close:hover { color: #4B5563; }

        /* ===== M4: Tombol Detail Biru Outline (Riwayat) ===== */
        .btn-detail-outline { background: #EFF6FF; border: 1px solid #BFDBFE; color: #1D4ED8; border-radius: 8px; padding: 6px 14px; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; }
        .btn-detail-outline:hover { background: #DBEAFE; color: #1E40AF; }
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
            'pengoven'   => 'Operator Pabrik',
            default      => 'Staff',
        };
    @endphp

    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-3 col-lg-2 sidebar">
                <div class="sidebar-header">
                    <div class="sidebar-logo">
                        <img src="{{ asset('images/LogoManggarSegerSari.png') }}" alt="Logo Manggarsegersari">
                        <div class="sidebar-logo-text">
                            <h5>Manggarsegersari</h5>
                            <small>Gula Semut Cilongok</small>
                        </div>
                    </div>
                    <button class="sidebar-toggle d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Buka menu">
                        <i class="bi bi-list"></i>
                    </button>
                </div>

                <div id="sidebarMenu" class="collapse d-md-flex flex-column flex-grow-1" style="min-height:0;">
                    <div class="sidebar-menu">
                        @if($role === 'pengoven')
                            <a href="{{ route('pengoven.home') }}"
                               class="{{ request()->routeIs('pengoven.home') ? 'active' : '' }}">
                                <i class="bi bi-house-door-fill"></i> Beranda
                            </a>
                            <a href="{{ route('oven.riwayat') }}"
                               class="{{ request()->routeIs('oven.riwayat') ? 'active' : '' }}">
                                <i class="bi bi-clock-history"></i> Riwayat Input
                            </a>
                        @else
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
                               class="{{ request()->is('output-pekerja*') || request()->is('pekerja*') || request()->is('mitra*') || request()->is('transaksi-keuangan*') || request()->is('laporan-rekapitulasi*') ? 'active' : '' }}">
                                <i class="bi bi-people-fill"></i> Administrasi &amp; Mitra
                            </a>
                        @endif
                    </div>

                    <div class="sidebar-footer">
                        <div class="status-info">
                            <span class="label">KONEKSI SERVER</span>
                            <span>Status Aktif</span>
                        </div>
                        <button type="button" onclick="mssOpenLogout()" class="btn-logout">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </button>
                    </div>
                </div>
            </nav>

            <main class="col-md-9 col-lg-10 main-content">
                <div class="topbar">
                    <div class="topbar-title">
                        <h4>@yield('page-title', 'Beranda')</h4>
                        <small>{{ now()->translatedFormat('l, d F Y') }} | Pabrik Cilongok</small>
                    </div>
                    <div class="topbar-actions">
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
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- ===== M4: Modal Menunggu Verifikasi ===== -->
    <div class="mss-modal-backdrop" id="modalMenunggu">
        <div class="mss-modal-box">
            <div class="d-flex gap-3 mb-3">
                <div class="mss-icon warn"><i class="bi bi-clock"></i></div>
                <div>
                    <h5>Menunggu Verifikasi Supervisor</h5>
                    <p>Data hasil oven telah tersimpan disistem dan sedang dalam antrean pemeriksaan oleh supervisor. Anda akan menerima notifikasi setelah data diverifikasi.</p>
                </div>
            </div>
            <div class="mss-actions">
                <button class="btn-mss btn-mss-primary" onclick="mssCloseModal('modalMenunggu'); openModalTambah()">Tambah Hasil Oven Baru</button>
                <button class="btn-mss" onclick="mssCloseModal('modalMenunggu'); window.location.href='{{ route('pengoven.home') }}'">Kembali ke Beranda</button>
            </div>
        </div>
    </div>

    <!-- ===== M4: Modal Input Ditolak ===== -->
    <div class="mss-modal-backdrop" id="modalDitolak">
        <div class="mss-modal-box">
            <div class="d-flex gap-3 mb-3">
                <div class="mss-icon danger"><i class="bi bi-x-lg"></i></div>
                <div>
                    <h5>Input Hasil Oven Ditolak</h5>
                    <p>Hasil oven tidak lolos verifikasi supervisor karena ada ketidaksesuaian data atau standar mutu. Silahkan lakukan edit pada data yang diajukan tanpa perlu input dari awal.</p>
                </div>
            </div>
            <div class="mss-actions">
                <button class="btn-mss btn-mss-primary" id="btnEditDitolak">Edit Data &amp; Kirim Ulang</button>
                <button class="btn-mss" onclick="mssCloseModal('modalDitolak'); window.location.href='{{ route('pengoven.home') }}'">Kembali ke Beranda</button>
            </div>
        </div>
    </div>

    <!-- ===== M4: Modal Hasil Terverifikasi ===== -->
    <div class="mss-modal-backdrop" id="modalTerverifikasi">
        <div class="mss-modal-box">
            <div class="d-flex gap-3 mb-3">
                <div class="mss-icon success"><i class="bi bi-check-lg"></i></div>
                <div>
                    <h5>Hasil Oven Terverifikasi</h5>
                    <p>Selamat! Data hasil oven Anda telah sukses diverifikasi oleh supervisor dan resmi tercatat ke dalam sistem stok gula semut.</p>
                </div>
            </div>
            <div class="mss-actions">
                <button class="btn-mss btn-mss-primary" onclick="mssCloseModal('modalTerverifikasi'); window.location.href='{{ route('oven.riwayat') }}'">Lihat Riwayat Input</button>
                <button class="btn-mss" onclick="mssCloseModal('modalTerverifikasi'); window.location.href='{{ route('pengoven.home') }}'">Kembali ke Beranda</button>
            </div>
        </div>
    </div>

    <!-- ===== M4: Modal Konfirmasi Hapus ===== -->
    <div class="mss-modal-backdrop" id="modalHapus">
        <div class="mss-modal-box">
            <div class="d-flex gap-3 mb-3">
                <div class="mss-icon alert"><i class="bi bi-exclamation-triangle"></i></div>
                <div>
                    <h5>Konfirmasi Hapus Hasil Oven</h5>
                    <p style="margin-bottom: 12px;">Tindakan ini akan menghapus catatan mutasi stok terkait</p>
                    <p style="color: #374151; font-weight: 500;">Apakah Anda yakin ingin menghapus data hasil oven ini?</p>
                </div>
            </div>
            <div class="mss-actions">
                <button class="btn-mss" onclick="mssCloseModal('modalHapus')">Batal</button>
                <form id="formHapusOven" method="POST" class="d-inline">@csrf @method('DELETE')
                    <button type="submit" class="btn-mss btn-mss-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>

    <!-- ===== M4: Modal Logout ===== -->
    <div class="mss-modal-backdrop" id="modalLogout">
        <div class="mss-modal-box">
            <div class="d-flex gap-3 mb-3">
                <div class="mss-icon alert"><i class="bi bi-box-arrow-right"></i></div>
                <div>
                    <h5>Ingin keluar dari akun?</h5>
                    <p>Sesi Anda akan diakhiri dan Anda perlu masuk kembali untuk mengakses akun</p>
                </div>
            </div>
            <div class="mss-actions">
                <button class="btn-mss" onclick="mssCloseModal('modalLogout')">Batal</button>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">@csrf
                    <button type="submit" class="btn-mss btn-mss-danger">Ya, Keluar</button>
                </form>
            </div>
        </div>
    </div>

    <!-- ===== M4: Toast Melayang ===== -->
    <div class="mss-toast" id="mssToast">
        <div class="mss-toast-icon"><i class="bi bi-check-lg"></i></div>
        <div class="mss-toast-content">
            <p class="mss-toast-title">Berhasil!</p>
            <p class="mss-toast-msg" id="mssToastMsg">Pesan sukses</p>
        </div>
        <button class="mss-toast-close" onclick="mssCloseToast()">&times;</button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function mssOpenModal(id) { document.getElementById(id).classList.add('show'); }
    function mssCloseModal(id) { document.getElementById(id).classList.remove('show'); }
    function mssOpenHapus(id) {
        document.getElementById('formHapusOven').action = '/oven-results/' + id;
        mssOpenModal('modalHapus');
    }
    function mssOpenLogout() { mssOpenModal('modalLogout'); }
    function mssOpenEditDitolak(id) {
        const btn = document.getElementById('btnEditDitolak');
        btn.dataset.ovenId = id;
        mssOpenModal('modalDitolak');
    }
    function mssOpenTerverifikasi() { mssOpenModal('modalTerverifikasi'); }
    function mssOpenMenunggu() { mssOpenModal('modalMenunggu'); }

    // Buka modal Tambah tanpa reload (kalau ada di halaman), fallback reload kalau nggak ada
    function openModalTambah() {
        const el = document.getElementById('modalTambah');
        if (el) {
            new bootstrap.Modal(el).show();
        } else {
            window.location.href = '{{ route('pengoven.home') }}';
        }
    }

    document.getElementById('btnEditDitolak').addEventListener('click', function() {
        const id = this.dataset.ovenId;
        if (id) {
            mssCloseModal('modalDitolak');
            window.location.href = '/oven-results/' + id + '/edit';
        }
    });

    function mssShowToast(msg) {
        document.getElementById('mssToastMsg').textContent = msg;
        document.getElementById('mssToast').classList.add('show');
        setTimeout(() => mssCloseToast(), 4000);
    }
    function mssCloseToast() { document.getElementById('mssToast').classList.remove('show'); }

    document.querySelectorAll('.mss-modal-backdrop').forEach(el => {
        el.addEventListener('click', function(e) {
            if (e.target === this) this.classList.remove('show');
        });
    });

    @if(session('success') && !session('show_modal_menunggu'))
        mssShowToast("{{ session('success') }}");
    @endif
    @if(session('show_modal_menunggu'))
        setTimeout(() => mssOpenModal('modalMenunggu'), 100);
    @endif
    </script>
    @stack('scripts')
</body>
</html>