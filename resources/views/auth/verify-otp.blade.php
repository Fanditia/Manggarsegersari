<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Manggarsegersari</title>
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
            max-width: 420px;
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
            margin-bottom: 16px;
            text-align: center;
        }

        .alert-info {
            background-color: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
            font-size: 12px;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            text-align: center;
        }

        .otp-section-label {
            text-align: center;
            font-size: 12px;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 12px;
        }

        .otp-inputs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .otp-digit {
            width: 46px;
            height: 46px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background-color: #e5e7eb;
            color: #111827;
            font-size: 15px;
            font-weight: 700;
            text-align: center;
            outline: none;
            transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .otp-digit:focus {
            background-color: #ffffff;
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.16);
        }

        .timer-text {
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 24px;
        }

        .timer-text strong {
            color: #111827;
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
                padding: 28px 20px 36px;
            }

            .otp-digit {
                width: 40px;
                height: 42px;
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
                    <h1>Verifikasi Email</h1>
                    <p>Masukkan kode verifikasi yang telah dikirim ke email Anda.</p>
                </div>

                @if (session('debug_otp'))
                    <div class="alert-info">
                        Kode OTP (uji coba): <strong>{{ session('debug_otp') }}</strong>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ url('/forgot-password/verify') }}" id="otpForm">
                    @csrf
                    <input type="hidden" name="otp" id="otpHidden">

                    <div class="otp-section-label">Kode Verifikasi</div>

                    <div class="otp-inputs">
                        @for ($i = 0; $i < 6; $i++)
                            <input
                                type="text"
                                inputmode="numeric"
                                maxlength="1"
                                class="otp-digit"
                                aria-label="Digit OTP {{ $i + 1 }}"
                                {{ $i === 0 ? 'autofocus' : '' }}
                            >
                        @endfor
                    </div>

                    <p class="timer-text">
                        Kode akan berakhir dalam <strong id="countdownTimer" data-remaining="{{ (int) ($remainingSeconds ?? 180) }}">03:00</strong>
                    </p>

                    <button type="submit" class="btn-submit">
                        <span>Lanjut</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </form>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const digits = Array.from(document.querySelectorAll('.otp-digit'));
            const otpHidden = document.getElementById('otpHidden');
            const otpForm = document.getElementById('otpForm');

            function syncOtpValue() {
                if (otpHidden) {
                    otpHidden.value = digits.map(function (d) {
                        return d.value.trim();
                    }).join('');
                }
            }

            digits.forEach(function (input, idx) {
                input.addEventListener('input', function () {
                    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 1);
                    syncOtpValue();
                    if (this.value && idx < digits.length - 1) {
                        digits[idx + 1].focus();
                    }
                });

                input.addEventListener('keydown', function (e) {
                    if (e.key === 'Backspace' && !this.value && idx > 0) {
                        digits[idx - 1].focus();
                    }
                });

                input.addEventListener('paste', function (e) {
                    e.preventDefault();
                    const clipboard = e.clipboardData || window.clipboardData;
                    const pasted = clipboard
                        ? clipboard.getData('text').replace(/[^0-9]/g, '').slice(0, 6)
                        : '';
                    if (!pasted) return;
                    pasted.split('').forEach(function (char, i) {
                        if (digits[i]) digits[i].value = char;
                    });
                    syncOtpValue();
                    const nextIndex = Math.min(pasted.length, digits.length - 1);
                    digits[nextIndex].focus();
                });
            });

            if (otpForm) {
                otpForm.addEventListener('submit', function () {
                    syncOtpValue();
                });
            }

            const timerEl = document.getElementById('countdownTimer');
            const rawRemaining = timerEl ? parseInt(timerEl.getAttribute('data-remaining'), 10) : 180;
            let remainingSeconds = Number.isNaN(rawRemaining) ? 180 : rawRemaining;

            function renderTimer() {
                if (!timerEl) return;
                const safeSec = Math.max(0, remainingSeconds);
                const mins = String(Math.floor(safeSec / 60)).padStart(2, '0');
                const secs = String(safeSec % 60).padStart(2, '0');
                timerEl.textContent = mins + ':' + secs;
            }

            renderTimer();
            const interval = setInterval(function () {
                remainingSeconds -= 1;
                renderTimer();
                if (remainingSeconds <= 0) {
                    clearInterval(interval);
                }
            }, 1000);
        });
    </script>
</body>
</html>
