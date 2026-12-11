<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - Manggarsegersari</title>
    @php
        $bgFiles = glob(public_path('images/Gula Semut*')) ?: glob(public_path('images/*gula*'));
        $bgUrl = !empty($bgFiles) ? asset('images/' . rawurlencode(basename($bgFiles[0]))) : asset('images/gula-semut.jpg');
    @endphp
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background-color: #e6eaef;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #1f2937;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .auth-shell {
            width: 100%;
            max-width: 1120px;
            min-height: 700px;
            background-color: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
            display: grid;
            grid-template-columns: 41% 59%;
            overflow: hidden;
        }

        /* Panel Kiri */
        .auth-visual {
            position: relative;
            margin: 16px;
            border-radius: 18px;
            background-color: #2b2118;
            background-image:
                linear-gradient(180deg, rgba(17, 13, 9, 0.52) 0%, rgba(17, 13, 9, 0.16) 45%, rgba(17, 13, 9, 0.25) 100%),
                url("{{ $bgUrl }}");
            background-size: cover;
            background-position: center;
            padding: 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #ffffff;
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1.5px solid rgba(255, 255, 255, 0.75);
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(255, 255, 255, 0.08);
            overflow: hidden;
            flex-shrink: 0;
        }

        .brand-logo img {
            width: 24px;
            height: 24px;
            object-fit: contain;
        }

        .brand-title {
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.01em;
        }

        .brand-subtitle {
            font-size: 10px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.78);
            margin-top: 2px;
        }

        /* Panel Kanan */
        .auth-content {
            padding: 32px 52px 36px;
            display: flex;
            flex-direction: column;
        }

        .top-tabs {
            display: flex;
            align-items: center;
            gap: 24px;
            border-bottom: 1px solid #eef0f3;
            padding-bottom: 12px;
            margin-bottom: 28px;
        }

        .tab-link {
            position: relative;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            color: #6b7280;
            padding-bottom: 12px;
            margin-bottom: -13px;
            transition: color 0.2s ease;
        }

        .tab-link:hover {
            color: #111827;
        }

        .tab-link.active {
            color: #166534;
        }

        .tab-link.active::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 2.5px;
            background-color: #16a34a;
            border-radius: 2px;
        }

        .form-wrapper {
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
        }

        .auth-heading {
            text-align: center;
            margin-bottom: 24px;
        }

        .auth-heading h1 {
            font-size: 30px;
            font-weight: 800;
            color: #111827;
            letter-spacing: -0.02em;
            margin-bottom: 6px;
        }

        .auth-heading p {
            font-size: 13px;
            line-height: 1.5;
            color: #6b7280;
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-size: 12.5px;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 14px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 16px;
            row-gap: 14px;
        }

        .form-group {
            min-width: 0;
        }

        .form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .input-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-left {
            position: absolute;
            left: 13px;
            color: #9ca3af;
            display: flex;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            height: 42px;
            padding: 0 14px 0 38px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background-color: #f9fafb;
            font-size: 13px;
            color: #111827;
            outline: none;
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.14);
        }

        .terms-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            line-height: 1.45;
            color: #6b7280;
            margin: 16px 0 18px;
            cursor: pointer;
        }

        .terms-row input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #16a34a;
            cursor: pointer;
            flex-shrink: 0;
        }

        .terms-highlight {
            color: #15803d;
            font-weight: 600;
        }

        .terms-brand {
            color: #4b5563;
            font-weight: 600;
        }

        .btn-submit {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 10px;
            background-color: #f6b927;
            color: #111827;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        .btn-submit:hover {
            background-color: #eab308;
        }

        .btn-submit:active {
            transform: scale(0.99);
        }

        .bottom-login {
            text-align: center;
            margin-top: 22px;
            font-size: 12.5px;
            color: #6b7280;
        }

        .bottom-login a {
            color: #111827;
            font-weight: 700;
            text-decoration: underline;
            margin-left: 2px;
        }

        @media (max-width: 900px) {
            .auth-shell {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .auth-visual {
                min-height: 200px;
                margin: 12px 12px 0;
            }

            .auth-content {
                padding: 24px 20px 30px;
            }

            .form-grid-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        {{-- Sisi Kiri: Foto Gula Semut & Identitas Brand --}}
        <aside class="auth-visual" aria-label="Manggarsegersari Gula Semut Cilongok">
            <div class="brand-box">
                <div class="brand-logo">
                    @php
                        $logoFiles = glob(public_path('images/LogoManggar*')) ?: glob(public_path('images/*logo*'));
                    @endphp
                    @if (!empty($logoFiles))
                        <img src="{{ asset('images/' . rawurlencode(basename($logoFiles[0]))) }}" alt="Logo Manggarsegersari">
                    @else
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"></circle>
                            <line x1="12" y1="3" x2="12" y2="21"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                        </svg>
                    @endif
                </div>
                <div>
                    <div class="brand-title">Manggarsegersari</div>
                    <div class="brand-subtitle">GULA SEMUT CILONGOK</div>
                </div>
            </div>
        </aside>

        {{-- Sisi Kanan: Navigasi Tab & Form Registrasi --}}
        <main class="auth-content">
            <nav class="top-tabs" aria-label="Navigasi Autentikasi">
                <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="tab-link">
                    Masuk Akun
                </a>
                <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="tab-link active">
                    Daftar Baru
                </a>
            </nav>

            <div class="form-wrapper">
                <div class="auth-heading">
                    <h1>Daftar Akun Baru</h1>
                    <p>Daftarkan diri anda untuk mencatat dan memantau<br>administrasi, keuangan, dan manajemen stok</p>
                </div>

                @if ($errors->any())
                    <div class="alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ url('/register') }}">
                    @csrf

                    <div class="form-grid-2">
                        {{-- 1. Nama Lengkap --}}
                        <div class="form-group">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <div class="input-box">
                                <span class="input-icon-left">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                    </svg>
                                </span>
                                <input
                                    id="name"
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name') }}"
                                    placeholder="Masukkan nama lengkap"
                                    required
                                    autofocus
                                >
                            </div>
                        </div>

                        {{-- 2. Email Operasional --}}
                        <div class="form-group">
                            <label for="email" class="form-label">Email Operasional</label>
                            <div class="input-box">
                                <span class="input-icon-left">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                    </svg>
                                </span>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="{{ old('email') }}"
                                    placeholder="Masukkan email"
                                    required
                                >
                            </div>
                        </div>

                        {{-- 3. Nomor WhatsApp / HP --}}
                        <div class="form-group">
                            <label for="phone" class="form-label">Nomor WhatsApp / HP</label>
                            <div class="input-box">
                                <span class="input-icon-left">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                    </svg>
                                </span>
                                <input
                                    id="phone"
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    value="{{ old('phone') }}"
                                    placeholder="Masukkan nomor"
                                    required
                                >
                            </div>
                        </div>

                        {{-- 4. Nama Perusahaan --}}
                        <div class="form-group">
                            <label for="company_name" class="form-label">Nama Perusahaan</label>
                            <div class="input-box">
                                <span class="input-icon-left">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="4" y="2" width="16" height="20" rx="2"></rect>
                                        <path d="M9 22v-4h6v4"></path>
                                        <path d="M8 6h.01M16 6h.01M12 6h.01M8 10h.01M16 10h.01M12 10h.01M8 14h.01M16 14h.01M12 14h.01"></path>
                                    </svg>
                                </span>
                                <input
                                    id="company_name"
                                    type="text"
                                    name="company_name"
                                    class="form-control"
                                    value="{{ old('company_name') }}"
                                    placeholder="Masukkan nama perusahaan"
                                    required
                                >
                            </div>
                        </div>

                        {{-- 5. Kata Sandi --}}
                        <div class="form-group">
                            <label for="password" class="form-label">Kata Sandi</label>
                            <div class="input-box">
                                <span class="input-icon-left">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                    </svg>
                                </span>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Masukkan kata sandi"
                                    required
                                >
                            </div>
                        </div>

                        {{-- 6. Konfirmasi Kata Sandi --}}
                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                            <div class="input-box">
                                <span class="input-icon-left">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                    </svg>
                                </span>
                                <input
                                    id="password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    class="form-control"
                                    placeholder="Ulangi kata sandi"
                                    required
                                >
                            </div>
                        </div>
                    </div>

                    <label class="terms-row">
                        <input type="checkbox" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                        <span>
                            Saya Menyetujui <span class="terms-highlight">Syarat &amp; Ketentuan</span> Serta <span class="terms-highlight">Kebijakan Privasi</span> <span class="terms-brand">Manggarsegersari</span>
                        </span>
                    </label>

                    <button type="submit" class="btn-submit">
                        <span>Daftar Sekarang</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>

                    <p class="bottom-login">
                        Sudah Punya Akun?
                        <a href="{{ url('/login') }}">Masuk ke akun</a>
                    </p>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
