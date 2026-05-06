<?php

namespace App\Models;

use Filament\Models\Contracts\HasAvatar;

/**
 * Account model shim to satisfy hardcoded vendor package references.
 * It extends the standard User model and uses the same table.
 */
class Account extends User implements HasAvatar
{
    protected $table = 'users';
    public function getFilamentAvatarUrl(): ?string
    {
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=FFFFFF&background=115e59';
    }
}
