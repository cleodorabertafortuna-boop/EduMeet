<?php

namespace App\Policies;

use App\Models\Certificate;
use App\Models\User;

class CertificatePolicy
{
    /** Sertifikat hanya bisa diunduh oleh pemiliknya atau admin. */
    public function download(User $user, Certificate $certificate): bool
    {
        return $user->isAdmin() || $certificate->registration->user_id === $user->id;
    }

    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }
}
