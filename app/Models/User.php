<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const ROLE_SUPERVISOR = 'supervisor';
    public const ROLE_PENGOVEN = 'pengoven';
    public const ALLOWED_ROLES = [
        self::ROLE_SUPERVISOR,
        self::ROLE_PENGOVEN,
        ];
    
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'company_name',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isSupervisor()
    {
        return $this->role === self::ROLE_SUPERVISOR;
    }
    public function isPengoven()
    {
        return $this->role === self::ROLE_PENGOVEN;
    }
    public function getDashboardUrl()
    {
        if ($this->role === self::ROLE_SUPERVISOR)
            {
                return '/supervisor/dashboard';
            }
        if ($this->role === self::ROLE_PENGOVEN) 
            {
                return '/pengoven/dashboard';
                }
    return '/';
    }
}
