@php
    $logoFiles = glob(public_path('images/Logo*')) ?: glob(public_path('images/*logo*'));
    $logoUrl = !empty($logoFiles) ? asset('images/' . rawurlencode(basename($logoFiles[0]))) : null;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manggarsegersari')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .btn-primary { background-color: #FBBF24; }
        .btn-primary:hover { background-color: #F59E0B; }
        .sidebar-active { background-color: #FBBF24; color: white; }
        .sidebar-active i { color: white; }
        .nav-icon { width: 20px; height: 20px; stroke-width: 2; }
    </style>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">
    <aside class="w-64 bg-[#0F5132] text-white flex flex-col fixed h-full">
        <div class="p-5 border-b border-[#0a3d26]">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-full overflow-hidden bg-white/10 border border-white/40 flex items-center justify-center shrink-0">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="Logo MASS" class="w-8 h-8 object-contain">
                    @else
                        <span class="text-yellow-500 font-bold text-xs">MSS</span>
                    @endif
                </div>
                <div>
                    <h1 class="font-bold text-yellow-500 text-base leading-tight">Manggarsegersari</h1>
                    <p class="text-[10px] text-gray-300">Gula Semut Cilongok</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 p-3 space-y-1 mt-2">
            <a href="/" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-[#0a3d26] transition text-white">
                <i data-lucide="home" class="nav-icon"></i>
                <span class="text-sm font-medium">Beranda</span>
            </a>
            <a href="{{ route('produksi-stok.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg sidebar-active">
                <i data-lucide="package" class="nav-icon"></i>
                <span class="text-sm font-medium">Manajemen Stok</span>
            </a>
            <a href="#" onclick="showToast('Fitur Pesanan & PO Buyer akan segera hadir!'); return false;" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-[#0a3d26] transition text-white cursor-pointer">
                <i data-lucide="bar-chart-3" class="nav-icon"></i>
                <span class="text-sm font-medium">Pesanan & PO Buyer</span>
            </a>
            <a href="#" onclick="showToast('Fitur Administrasi & Mitra akan segera hadir!'); return false;" class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-[#0a3d26] transition text-white cursor-pointer">
                <i data-lucide="users" class="nav-icon"></i>
                <span class="text-sm font-medium">Administrasi & Mitra</span>
            </a>
        </nav>

        <div class="p-4 border-t border-[#0a3d26]">
            <div class="flex items-center justify-between text-xs text-gray-300 mb-3">
                <span>KONEKSI SERVER</span>
                <span class="flex items-center gap-1.5">
                    <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                    Status Aktif
                </span>
            </div>
            <!-- Tombol Keluar: buka modal logout -->
            <button onclick="openLogoutModal()" class="w-full py-2.5 bg-gray-200 hover:bg-gray-300 rounded-lg text-sm text-red-500 transition flex items-center justify-center gap-2 font-medium">
                <i data-lucide="log-out" class="nav-icon text-red-500"></i>
                <span>Keluar</span>
            </button>
        </div>
    </aside>

    <main class="flex-1 ml-64">
        <header class="bg-white px-8 py-5 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Beranda')</h2>
                <p class="text-sm text-gray-500 mt-1">Minggu, 25 Oktober 2026 | Pabrik Cilongok</p>
            </div>
            <div class="flex items-center gap-2 bg-gray-50 px-3 py-2 rounded-full border border-gray-200 cursor-pointer hover:bg-gray-100 transition" onclick="showToast('Menu profil: Mas Ade - Mandor Operasional')">
                <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center text-white font-bold text-xs">MA</div>
                <div class="text-left mr-2">
                    <p class="text-sm font-semibold text-gray-800 leading-tight">Mas Ade</p>
                    <p class="text-[10px] text-green-600">Mandor Operasional</p>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500"></i>
            </div>
        </header>

        <div class="p-8 pt-6">
            @yield('content')
        </div>
    </main>
</div>

<!-- Toast Notification -->
<div id="toast" class="hidden fixed top-6 right-6 bg-white border-l-4 border-green-500 rounded-lg shadow-lg p-4 z-50 min-w-[300px]">
    <div class="flex items-start gap-3">
        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
            <i data-lucide="check" class="w-4 h-4 text-green-600"></i>
        </div>
        <div class="flex-1">
            <p class="font-bold text-gray-800 text-sm">Berhasil!</p>
            <p id="toastMessage" class="text-xs text-gray-600 mt-0.5">Pesan sukses</p>
        </div>
        <button onclick="closeToast()" class="text-gray-400 hover:text-gray-600">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Produksi -->
<div id="confirmModal" class="hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md">
        <div class="p-6">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i data-lucide="alert-triangle" class="w-6 h-6 text-red-500"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-lg">Konfirmasi Hapus Produksi</h3>
                    <p class="text-sm text-gray-500 mt-1">Data produksi beserta catatan mutasi stoknya akan dihapus secara permanen.</p>
                </div>
            </div>
            <p id="confirmMessage" class="text-sm text-gray-700 mb-6 ml-16">Apakah Anda yakin ingin menghapus data produksi ini?</p>
            <div class="flex justify-end gap-3">
                <button onclick="closeConfirmModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50 text-gray-700">Batal</button>
                <button id="confirmActionBtn" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-medium">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Logout (SESUAI FIGMA) -->
<div id="logoutModal" class="hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md">
        <div class="p-6">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i data-lucide="log-out" class="w-6 h-6 text-red-500"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-lg">Ingin keluar dari akun?</h3>
                    <p class="text-sm text-gray-500 mt-1">Sesi Anda akan diakhiri dan Anda perlu masuk kembali untuk mengakses akun</p>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button onclick="closeLogoutModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50 text-gray-700">Batal</button>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-medium">Ya, Keluar</button>
                </form>
            </div>
        </div>
    </div>
</div>

@stack('scripts')
<script>
    lucide.createIcons();

    // === Modal Hapus ===
    let confirmCallback = null;
    function openConfirmModal(message, callback) {
        document.getElementById('confirmMessage').textContent = message;
        confirmCallback = callback;
        document.getElementById('confirmModal').classList.remove('hidden');
        lucide.createIcons();
    }
    function closeConfirmModal() {
        document.getElementById('confirmModal').classList.add('hidden');
        confirmCallback = null;
    }
    document.getElementById('confirmActionBtn').addEventListener('click', function() {
        if (confirmCallback) confirmCallback();
        closeConfirmModal();
    });

    // === Modal Logout ===
    function openLogoutModal() {
        document.getElementById('logoutModal').classList.remove('hidden');
        lucide.createIcons();
    }
    function closeLogoutModal() {
        document.getElementById('logoutModal').classList.add('hidden');
    }

    // === Toast ===
    let toastTimeout;
    function showToast(message) {
        document.getElementById('toastMessage').textContent = message;
        document.getElementById('toast').classList.remove('hidden');
        lucide.createIcons();
        clearTimeout(toastTimeout);
        toastTimeout = setTimeout(() => closeToast(), 4000);
    }
    function closeToast() { document.getElementById('toast').classList.add('hidden'); }

    // Tutup modal kalau klik di luar
    document.getElementById('confirmModal').addEventListener('click', function(e) {
        if (e.target === this) closeConfirmModal();
    });
    document.getElementById('logoutModal').addEventListener('click', function(e) {
        if (e.target === this) closeLogoutModal();
    });

    @if(session('success'))
        showToast("{{ session('success') }}");
    @endif
</script>
</body>
</html>