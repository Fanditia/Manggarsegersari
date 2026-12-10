<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Manggarsegersari</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-amber-50 text-stone-800">
    <div class="min-h-screen grid grid-cols-1 md:grid-cols-2">
        <div class="hidden md:flex flex-col justify-between bg-emerald-900 text-amber-50 p-10">
            <div>
                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-amber-400/20 text-amber-300">
                    Sistem Operasional Internal
                </span>
                <h1 class="mt-4 text-3xl font-bold leading-snug">Manggarsegersari Gula Semut</h1>
                <p class="mt-2 text-emerald-100 text-sm">
                    Akses khusus tim supervisor dan pengoven dengan akun resmi @manggarsegersari.com.
                </p>
            </div>
            <p class="text-xs text-emerald-200/80">Cilongok, Banyumas</p>
        </div>

        <div class="flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-md bg-white border border-amber-200 rounded-xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-emerald-950">Masuk ke Akun</h2>
                <p class="text-sm text-stone-500 mt-1">Gunakan email @manggarsegersari.com yang terdaftar.</p>

                @if (session('error'))
                    <div class="mt-4 p-3 rounded-lg bg-red-50 text-red-700 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-4 p-3 rounded-lg bg-red-50 text-red-700 text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ url('/login') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-emerald-700 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Password</label>
                        <input type="password" name="password" required
                            class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-emerald-700 focus:outline-none">
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="inline-flex items-center gap-2 text-stone-600">
                            <input type="checkbox" name="remember" class="rounded border-stone-300 text-emerald-800">
                            <span>Ingat saya</span>
                        </label>
                        <a href="{{ url('/register') }}" class="text-emerald-800 font-medium hover:underline">
                            Daftar akun staf
                        </a>
                    </div>

                    <button type="submit"
                        class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                        Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
