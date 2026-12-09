<?php

namespace App\Policies;

use App\Models\Registration;
use App\Models\User;

class RegistrationPolicy
{
    /** Peserta hanya boleh melihat pendaftarannya sendiri; admin boleh semua. */
    public function view(User $user, Registration $registration): bool
    {
        return $user->isAdmin() || $registration->user_id === $user->id;
    }

    /** Hanya admin yang boleh memverifikasi. */
    public function verify(User $user, Registration $registration): bool
    {
        return $user->isAdmin();
    }
}
