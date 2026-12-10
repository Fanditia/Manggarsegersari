<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Staf - Manggarsegersari</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-amber-50 text-stone-800">
    <div class="min-h-screen grid grid-cols-1 md:grid-cols-2">
        <div class="hidden md:flex flex-col justify-between bg-emerald-900 text-amber-50 p-10">
            <div>
                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-amber-400/20 text-amber-300">
                    Aktivasi Akun Tim
                </span>
                <h1 class="mt-4 text-3xl font-bold leading-snug">Manggarsegersari Gula Semut</h1>
                <p class="mt-2 text-emerald-100 text-sm">
                    Hanya email @manggarsegersari.com yang sudah masuk daftar izin yang dapat mendaftar.
                </p>
            </div>
            <p class="text-xs text-emerald-200/80">Supervisor &amp; Pengoven</p>
        </div>

        <div class="flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-md bg-white border border-amber-200 rounded-xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-emerald-950">Registrasi Staf</h2>
                <p class="text-sm text-stone-500 mt-1">Lengkapi data sesuai email operasional kamu.</p>

                @if ($errors->any())
                    <div class="mt-4 p-3 rounded-lg bg-red-50 text-red-700 text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ url('/register') }}" class="mt-5 space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-emerald-700 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Email (@manggarsegersari.com)</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-emerald-700 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">No. HP / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required
                            class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-emerald-700 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Nama Unit / Perusahaan</label>
                        <input type="text" name="company_name" value="{{ old('company_name', 'Manggarsegersari') }}" required
                            class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-emerald-700 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Password</label>
                        <input type="password" name="password" required
                            class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-emerald-700 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-emerald-700 focus:outline-none">
                    </div>

                    <label class="flex items-start gap-2 text-xs text-stone-600 pt-1">
                        <input type="checkbox" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} required
                            class="mt-0.5 rounded border-stone-300 text-emerald-800">
                        <span>Saya menyetujui syarat dan kebijakan privasi penggunaan sistem internal.</span>
                    </label>

                    <button type="submit"
                        class="w-full bg-emerald-800 hover:bg-emerald-900 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                        Daftar Akun
                    </button>

                    <p class="text-center text-sm text-stone-600 pt-1">
                        Sudah punya akun?
                        <a href="{{ url('/login') }}" class="text-amber-600 font-semibold hover:underline">Masuk</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
