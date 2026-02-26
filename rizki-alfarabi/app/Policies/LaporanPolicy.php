<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Laporan;

class LaporanPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Semua user bisa melihat daftar laporan
    }

    public function view(User $user, Laporan $laporan): bool
    {
        return true; // Semua user bisa melihat detail laporan
    }

    public function create(User $user): bool
    {
        return $user->isAdmin(); // Hanya admin yang bisa membuat laporan
    }

    public function update(User $user, Laporan $laporan): bool
    {
        return $user->isAdmin(); // Hanya admin yang bisa mengupdate laporan
    }

    public function delete(User $user, Laporan $laporan): bool
    {
        return $user->isAdmin(); // Hanya admin yang bisa menghapus laporan
    }
}
