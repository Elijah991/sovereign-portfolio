<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Only the user whose email is allow-listed in the environment (see config/portfolio.php
     * and FILAMENT_ALLOWED_EMAIL in .env) may open the Filament /admin panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        $allowed = config('portfolio.filament_admin_email');
        if (! is_string($allowed) || $allowed === '') {
            return false;
        }

        $allowed = Str::lower(trim($allowed));
        if ($allowed === '' || $allowed === 'your_email_here') {
            return false;
        }

        return Str::lower((string) $this->email) === $allowed;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}