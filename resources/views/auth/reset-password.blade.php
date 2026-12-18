<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masukkan Kata Sandi Baru - Manggarsegersari</title>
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
            max-width: 1080px;
            min-height: 680px;
            background-color: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
            display: grid;
            grid-template-columns: 44% 56%;
            overflow: hidden;
        }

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

        .auth-content {
            padding: 36px 56px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-wrapper {
            width: 100%;
            max-width: 410px;
            margin: 0 auto;
        }

        .auth-heading {
            text-align: center;
            margin-bottom: 30px;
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
            margin-bottom: 18px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 18px;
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
            padding: 0 16px 0 40px;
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

        .btn-submit {
            margin-top: 10px;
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
                padding: 28px 24px 36px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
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

        <main class="auth-content">
            <div class="form-wrapper">
                <div class="auth-heading">
                    <h1>Masukkan Kata Sandi Baru</h1>
                    <p>Masukkan Kata sandi baru anda untuk mengganti<br>kata sandi lama anda</p>
                </div>

                @if ($errors->any())
                    <div class="alert-error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ url('/forgot-password/reset') }}">
                    @csrf

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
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
                                placeholder="Masukkan Password baru"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Ulangi Password</label>
                        <div class="input-box">
                            <span class="input-icon-left">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </span>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Masukkan Ulang Password baru"
                                required
                            >
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <span>Lanjut</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
