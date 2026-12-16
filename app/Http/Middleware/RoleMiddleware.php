<?php

namespace App\Http\Middleware;

use App\Models\AllowedEmail;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silahkan login terlebih dahulu.');
        }

        $user = Auth::user();
        $email = strtolower(trim((string) $user->email));
        $allowedRoles = [User::ROLE_SUPERVISOR, User::ROLE_PENGOVEN];

        if (!in_array($user->role, $allowedRoles)) {
            return $this->kickToLogin('Akun ini tidak diizinkan mengakses sistem.');
        }
        if (!str_ends_with($email, '@manggarsegersari.com')) {
            return $this->kickToLogin('Gunakan email @manggarsegersari.com.');
        }
        $isListed = AllowedEmail::where('email', $email)
        ->where('role', $user->role)
        ->exists();

        if (!$isListed) {
            return $this->kickToLogin('Akun email ini sudah tidak aktif.');
        }
        if ($user->role !== $role) {
            return $this->kickToLogin('Anda tidak memeiliki akses ke halaman ini.');
        }
        return $next($request);
    }
    private function kickToLogin(string $message)
    {
        Auth::Logout();
        return redirect('/login')->with('error', $message);
    }
}
