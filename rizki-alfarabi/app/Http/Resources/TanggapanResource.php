<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Tanggapan;

class TanggapanPolicy
{
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugas(); // Admin dan petugas bisa memberi tanggapan
    }

    public function update(User $user, Tanggapan $tanggapan): bool
    {
        return $user->isAdmin() || ($user->isPetugas() && $user->id === $tanggapan->user_id);
    }

    public function delete(User $user, Tanggapan $tanggapan): bool
    {
        return $user->isAdmin();
    }
}
