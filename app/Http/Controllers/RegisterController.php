<?php

namespace App\Http\Controllers;

use App\Models\AllowedEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }
    public function store(Request $request)
    {
        $cleanEmail = strtolower(trim((string) $request->email));
        $request->merge(['email' => $cleanEmail]);
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|string|email|max:150|unique:users,email',
            'phone' => ['required', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'password' => 'required|string|min:8|confirmed',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi',
            'email.unique' => 'Email sudah terdaftar. Silahkan masuk.',
            'phone.regex' => 'Nomor telepon tidak valid.',
            'password.min' => 'Kata sandi minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok',
        ]);
        if (!str_ends_with($data['email'], '@manggarsegersari.com')) {
            return $this->tolakEmail(
                $request, 'Gunakan email @manggarsegersari.com untuk mendaftar.'
            );
        }
        $allowed = AllowedEmail::where('email', $data['email'])->first();
        $allowedRoles = [User::ROLE_SUPERVISOR, User::ROLE_PENGOVEN];
        
        if (!$allowed || !in_array($allowed->role, $allowedRoles, true)) {
            return $this->tolakEmail(
                $request, 'Akun email ini tidak diizinkan mendaftar. Hubungi Supervisor untuk penambahan akses'
            );
        }
        $user = User::create([
            'name' => $data['nama'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => $allowed->role,
            'password' => $data['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->getDashboardUrl());
    }
    private function tolakEmail(Request $request, string $pesan)
    {
        return back()
        ->withErrors(['email' => $pesan])
        ->onlyInput('name', 'email', 'phone', 'company_name');
    }
}
