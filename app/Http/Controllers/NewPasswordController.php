<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class NewPasswordController extends Controller
{
    public function create()
    {
        return view('auth.reset-password');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Ulangi password tidak sesuai dengan password baru.',
        ]);

        // Ambil email dari session hasil verifikasi OTP / lupa password (atau user yang sedang login)
        $email = $request->session()->get('reset_password_email')
        ?? ($request->session()->get('otp_verified') ? $request->session()->get('otp_email') : null)
        ?? $request->user()?->email;


        if (! $email) {
            return redirect('/login')->withErrors([
                'email' => 'Sesi penggantian kata sandi tidak ditemukan. Silakan ulangi proses.',
            ]);
        }

        $user = User::where('email', $email)->firstOrFail();
        $user->password = $validated['password'];
        $user->save();

        $request->session()->forget('reset_password_email');

        return redirect('/login')->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk.');
    }
}
