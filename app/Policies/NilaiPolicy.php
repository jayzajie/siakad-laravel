<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Nilai;

class NilaiPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view grades (filtered by role in controller)
    }

    public function view(User $user, Nilai $nilai): bool
    {
        // Admin and guru can view all
        if ($user->isAdmin() || $user->isGuru()) {
            return true;
        }

        // Siswa can view own grades
        if ($user->isSiswa() && $user->siswa?->id === $nilai->siswa_id) {
            return true;
        }

        // TODO: Ortu can view child grades
        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'guru']);
    }

    public function update(User $user, Nilai $nilai): bool
    {
        return $user->hasAnyRole(['admin', 'guru']);
    }

    public function delete(User $user, Nilai $nilai): bool
    {
        return $user->isAdmin();
    }
}
