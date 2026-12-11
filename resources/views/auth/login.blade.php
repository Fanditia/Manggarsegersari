<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun - Manggarsegersari</title>
    @php
        $bgFiles = glob(public_path('images/Gula Semut*')) ?: glob(public_path('images/*gula*'));
        $bgUrl = !empty($bgFiles) ? asset('images/' . rawurlencode(basename($bgFiles[0]))) : asset('images/gula-semut.jpg');

        $quickEmails = [
            'manggarsegarasarai@gmail.com',
            'manggarsegarasaraipengovenan@gmail.com',
        ];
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
            max-width: 1080px;
            min-height: 680px;
            background-color: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
            display: grid;
            grid-template-columns: 44% 56%;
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
            padding: 36px 56px 40px;
            display: flex;
            flex-direction: column;
        }

        .top-tabs {
            display: flex;
            align-items: center;
            gap: 24px;
            border-bottom: 1px solid #eef0f3;
            padding-bottom: 12px;
            margin-bottom: 36px;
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
            max-width: 410px;
            margin: 0 auto;
        }

        .auth-heading {
            text-align: center;
            margin-bottom: 28px;
        }

        .auth-heading h1 {
            font-size: 30px;
            font-weight: 800;
            color: #111827;
            letter-spacing: -0.02em;
            margin-bottom: 8px;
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
            margin-bottom: 16px;
        }

        .alert-status {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
            font-size: 12.5px;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        .form-group {
            margin-bottom: 16px;
            position: relative;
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
            left: 14px;
            color: #9ca3af;
            display: flex;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            height: 44px;
            padding: 0 42px 0 40px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background-color: #f9fafb;
            font-size: 13.5px;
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

        .toggle-dropdown-btn,
        .toggle-password-btn {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }

        .toggle-dropdown-btn:hover,
        .toggle-password-btn:hover {
            color: #4b5563;
        }

        .email-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
            padding: 6px;
            z-index: 30;
        }

        .email-dropdown.show {
            display: block;
        }

        .email-option {
            width: 100%;
            border: none;
            background: transparent;
            border-radius: 8px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: left;
            font-size: 13px;
            color: #1f2937;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .email-option:hover {
            background-color: #f3f4f6;
        }

        .email-option svg {
            color: #6b7280;
            flex-shrink: 0;
        }

        .forgot-row {
            display: flex;
            justify-content: flex-end;
            margin-top: -6px;
            margin-bottom: 18px;
        }

        .forgot-link {
            font-size: 12px;
            font-weight: 500;
            color: #6b7280;
            text-decoration: none;
        }

        .forgot-link:hover {
            color: #111827;
            text-decoration: underline;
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

        .bottom-register {
            text-align: center;
            margin-top: 24px;
            font-size: 12.5px;
            color: #6b7280;
        }

        .bottom-register a {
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
                min-height: 210px;
                margin: 12px 12px 0;
            }

            .auth-content {
                padding: 24px 24px 32px;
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

        {{-- Sisi Kanan: Navigasi Tab & Form Login --}}
        <main class="auth-content">
            <nav class="top-tabs" aria-label="Navigasi Autentikasi">
                <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="tab-link active">
                    Masuk Akun
                </a>
                <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="tab-link">
                    Daftar Baru
                </a>
            </nav>

            <div class="form-wrapper">
                <div class="auth-heading">
                    <h1>Selamat Datang</h1>
                    <p>masuk ke akun anda untuk mencatat dan memantau administrasi, keuangan, dan manajemen stok</p>
                </div>

                @if (session('status'))
                    <div class="alert-status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ Route::has('login') ? route('login') : url('/login') }}">
                    @csrf

                    <div class="form-group" id="emailDropdownGroup">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-box">
                            <span class="input-icon-left">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
                                autofocus
                                autocomplete="off"
                            >
                            <button
                                type="button"
                                class="toggle-dropdown-btn"
                                id="toggleEmailDropdown"
                                aria-label="Pilih email tersimpan"
                                aria-expanded="false"
                            >
                                <svg id="emailChevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </button>
                        </div>

                        <div class="email-dropdown" id="emailDropdownMenu" role="listbox" aria-label="Daftar Email Cepat">
                            @foreach ($quickEmails as $quickEmail)
                                <button type="button" class="email-option" data-email="{{ $quickEmail }}">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    <span>{{ $quickEmail }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <div class="input-box">
                            <span class="input-icon-left">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </span>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan Kata Sandi"
                                required
                                autocomplete="current-password"
                            >
                            <button
                                type="button"
                                class="toggle-password-btn"
                                id="togglePassword"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                            >
                                <svg id="eyeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="forgot-row">
                        <a href="{{ Route::has('password.request') ? route('password.request') : url('/forgot-password') }}" class="forgot-link">
                            Lupa Kata Sandi?
                        </a>
                    </div>

                    <button type="submit" class="btn-submit">
                        <span>Masuk ke akun</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </form>

                <p class="bottom-register">
                    Belum Punya Akun?
                    <a href="{{ Route::has('register') ? route('register') : url('/register') }}">Daftar</a>
                </p>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                });
            }

            const dropdownGroup = document.getElementById('emailDropdownGroup');
            const emailInput = document.getElementById('email');
            const toggleDropdownBtn = document.getElementById('toggleEmailDropdown');
            const dropdownMenu = document.getElementById('emailDropdownMenu');
            const emailChevron = document.getElementById('emailChevron');
            const emailOptions = document.querySelectorAll('.email-option');

            function setDropdownOpen(isOpen) {
                if (!dropdownMenu || !toggleDropdownBtn) return;
                dropdownMenu.classList.toggle('show', isOpen);
                toggleDropdownBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                if (emailChevron) {
                    emailChevron.style.transform = isOpen ? 'rotate(180deg)' : 'rotate(0deg)';
                    emailChevron.style.transition = 'transform 0.18s ease';
                }
            }

            if (emailInput && dropdownMenu) {
                emailInput.addEventListener('focus', function () {
                    setDropdownOpen(true);
                });
            }

            if (toggleDropdownBtn && dropdownMenu) {
                toggleDropdownBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const willOpen = !dropdownMenu.classList.contains('show');
                    setDropdownOpen(willOpen);
                    if (willOpen && emailInput) {
                        emailInput.focus();
                    }
                });
            }

            emailOptions.forEach(function (option) {
                option.addEventListener('click', function () {
                    const selectedEmail = this.getAttribute('data-email');
                    if (emailInput && selectedEmail) {
                        emailInput.value = selectedEmail;
                        emailInput.dispatchEvent(new Event('change'));
                    }
                    setDropdownOpen(false);
                    if (passwordInput) {
                        passwordInput.focus();
                    }
                });
            });

            document.addEventListener('click', function (e) {
                if (dropdownGroup && !dropdownGroup.contains(e.target)) {
                    setDropdownOpen(false);
                }
            });
        });
    </script>
</body>
</html>
