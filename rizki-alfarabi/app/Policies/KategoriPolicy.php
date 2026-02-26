<?php

namespace App\Policies;

use App\Models\User;
use App\Models\KategoriLaporan;

class KategoriPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, KategoriLaporan $kategori): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, KategoriLaporan $kategori): bool
    {
        return $user->isAdmin();
    }
}
