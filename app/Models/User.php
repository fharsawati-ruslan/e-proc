<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        return true; // sementara izinkan semua user, nanti bisa dibatasi role
    }

    // ... sisanya biarkan seperti semula
}
