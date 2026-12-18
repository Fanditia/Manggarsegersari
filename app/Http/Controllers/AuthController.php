<?php

namespace App\Http\Controllers;

use App\Models\AllowedEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController Extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ],
        [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $email = strtolower(trim((string) $request->email));

        if (!str_ends_with($email, '@manggarsegersari.com')) {
            return $this->gagalLogin($request, 'Gunakan email @manggarsegersari.com untuk masuk.');
        }

        $allowed = AllowedEmail::where('email', $email)->first();

        if (!$allowed) {
            return $this->gagalLogin($request, 'Akun email ini tidak diizinkan masuk.');
        }

        if (!Auth::attempt(['email' => $email, 'password' => $request->password])) {
            return $this->gagalLogin($request, 'Email atau kata sandi salah.');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $allowedRoles = [User::ROLE_SUPERVISOR, User::ROLE_PENGOVEN];

        if (!in_array($user->role, $allowedRoles, true)) {
            $this->resetSession($request);

            return $this->gagalLogin($request, 'Akun email ini tidak memiliki akses ke sistem.');
        }

        $request->session()->regenerate();

        return redirect()->intended($user->getDashboardUrl());
    }
    public function logout(Request $request)
    {
        $this->resetSession($request);

        return redirect('/login');
    }

    private function gagalLogin(Request $request, string $pesan)
    {
        return back()
        ->withInput($request->only('email'))
        ->withErrors(['email' => $pesan]);
    }

    private function resetSession(Request $request): void
    {
        Auth::Logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}