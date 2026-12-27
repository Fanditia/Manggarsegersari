<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\OutputPekerjaController;
use App\Http\Controllers\PekerjaController;
use App\Http\Controllers\ProductionStockController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\LaporanRekapitulasiController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('home');

// Route M1
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/forgot-password', fn () => view('auth.forgot-password'))->name('password.request');

    Route::post('/forgot-password/send-otp', function (Request $request) {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format alamat email tidak valid.',
            'email.exists'   => 'Email belum terdaftar di sistem.',
        ]);

        $otp = (string) random_int(100000, 999999);
        session([
            'otp_email'      => $request->email,
            'otp_code'       => $otp,
            'otp_expires_at' => now()->addMinutes(3)->timestamp,
            'otp_verified'   => false,
        ]);

        Log::info("OTP reset password untuk {$request->email}: {$otp}");
        if (!in_array(config('mail.default'), ['log', 'array'], true)) {
            Mail::raw("Kode OTP reset kata sandi Manggarsegersari Anda adalah: {$otp} (berlaku 3 menit).", function ($m) use ($request) {
                $m->to($request->email)->subject('Kode Verifikasi OTP - Manggarsegersari');
            });
        }

        $flash = ['status' => 'Kode OTP telah dikirim ke email Anda.'];
        if (app()->environment('local')) {
            $flash['debug_otp'] = $otp;
        }

        return redirect('/forgot-password/verify')->with($flash);
    })->name('password.otp.send');

    Route::get('/forgot-password/verify', function () {
        if (!session('otp_email') || !session('otp_expires_at')) {
            return redirect('/forgot-password');
        }
        $remainingSeconds = max(0, (int) session('otp_expires_at') - now()->timestamp);
        return view('auth.verify-otp', compact('remainingSeconds'));
    })->name('password.otp.verify.form');

    Route::post('/forgot-password/verify', function (Request $request) {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Masukkan 6 digit kode verifikasi.',
            'otp.digits'   => 'Kode verifikasi harus terdiri dari 6 angka.',
        ]);

        if (now()->timestamp > (int) session('otp_expires_at', 0)) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang OTP.']);
        }
        if ($request->otp !== (string) session('otp_code')) {
            return back()->withErrors(['otp' => 'Kode OTP tidak sesuai.']);
        }

        session([
            'otp_verified'         => true,
            'reset_password_email' => session('otp_email'),
        ]);

        return redirect('/forgot-password/reset');
    })->name('password.otp.verify');

    Route::get('/forgot-password/reset', function () {
        if (!session('otp_email') || !session('otp_verified')) {
            return redirect('/forgot-password');
        }
        return view('auth.reset-password');
    })->name('password.otp.reset.form');

    Route::post('/forgot-password/reset', function (Request $request) {
        if (!session('otp_email') || !session('otp_verified')) {
            return redirect('/forgot-password');
        }

        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required'  => 'Kata sandi baru wajib diisi.',
            'password.min'       => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::where('email', session('otp_email'))->first();
        if (!$user) {
            return redirect('/forgot-password')->withErrors(['email' => 'Akun tidak ditemukan.']);
        }

        $user->update(['password' => $request->password]);
        session()->forget(['otp_email', 'otp_code', 'otp_expires_at', 'otp_verified', 'reset_password_email']);

        return redirect('/login')->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk.');
    })->name('password.otp.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->get('/dashboard', function (Request $request) {
    $target = method_exists($request->user(), 'getDashboardUrl') ? $request->user()->getDashboardUrl() : '/pengoven/home';
    return redirect($target === '/dashboard' ? '/pengoven/home' : $target);
})->name('dashboard');

Route::middleware(['auth', 'role:pengoven'])->group(function () {
    Route::get('/pengoven/home', [App\Http\Controllers\OvenResultController::class, 'index'])->name('pengoven.home');
    Route::get('/pengoven/riwayat', [App\Http\Controllers\OvenResultController::class, 'riwayat'])->name('oven.riwayat');
    Route::resource('oven-results', App\Http\Controllers\OvenResultController::class)->except(['index']);
});

// Route M2
Route::middleware(['auth', 'role:supervisor'])->group(function () {
Route::resource('output-pekerja', OutputPekerjaController::class)->except(['show', 'create', 'edit']);
Route::resource('mitra', MitraController::class)->except('show');
Route::resource('pekerja', PekerjaController::class)->except('show');
// Route M3 - Produksi Stok Harian
Route::get('produksi-stok/csv', [ProductionStockController::class, 'exportCsv'])->name('produksi-stok.csv');
Route::resource('produksi-stok', ProductionStockController::class);
// Route M5
Route::resource ('purchase-orders', PurchaseOrderController::class);
});


// Route M6 (Dashboard Supervisor)
Route::middleware(['auth', 'role:supervisor'])->group(function () {
    Route::get('/supervisor/dashboard', [DashboardController::class, 'index'])->name('supervisor.dashboard');
    Route::get('/beranda', fn (Request $request) => redirect()->route('supervisor.dashboard', $request->query()))->name('beranda');
    Route::post('/verifikasi/{id}', [DashboardController::class, 'verifikasi'])->name('data.verifikasi');
    Route::post('/verifikasi/{id}/revisi', [DashboardController::class, 'revisi'])->name('data.revisi');

    // Catatan Transaksi
    Route::resource('transaksi-keuangan', TransactionController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->names('transaksi-keuangan');
    
    // Laporan Rekapitulasi Owner
    Route::get('/laporan-rekapitulasi', [LaporanRekapitulasiController::class, 'index'])->name('laporan.index');
    Route::get('/laporan-rekapitulasi/export', [LaporanRekapitulasiController::class, 'export'])->name('laporan.export');
});
