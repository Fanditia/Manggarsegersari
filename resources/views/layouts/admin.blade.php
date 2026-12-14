<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Manggarsegersari')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #212529; color: white; padding-top: 20px; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 10px 15px; display: block; }
        .sidebar a:hover, .sidebar a.active { background-color: #ffc107; color: #000; border-radius: 5px; }
        .content { padding: 20px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-none d-md-block sidebar">
                <h4 class="text-center text-warning mb-4">Manggarsegersari</h4>
                <a href="/produk" class="{{ request()->is('produk*') ? 'active' : '' }}">📦 Produk</a>
                <a href="/mitra" class="{{ request()->is('mitra*') ? 'active' : '' }}">🤝 Mitra</a>
                <a href="/kategori-transaksi" class="{{ request()->is('kategori-transaksi*') ? 'active' : '' }}">📂 Kategori Transaksi</a>
                <hr>
                <a href="/" class="text-danger">🏠 Ke Landing Page</a>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto content">
                <h2>@yield('page-title', 'Dashboard')</h2>
                <hr>
                
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>