<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Siswa;

class SiswaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'guru']);
    }

    public function view(User $user, Siswa $siswa): bool
    {
        // Admin and guru can view, siswa can view own data, ortu can view child data
        if ($user->isAdmin() || $user->isGuru()) {
            return true;
        }

        if ($user->isSiswa() && $user->siswa?->id === $siswa->id) {
            return true;
        }

        // TODO: implement ortu checking for their child
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Siswa $siswa): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Siswa $siswa): bool
    {
        return $user->isAdmin();
    }
}
