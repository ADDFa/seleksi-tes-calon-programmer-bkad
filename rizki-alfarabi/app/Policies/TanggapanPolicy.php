<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Tanggapan;
use Illuminate\Auth\Access\HandlesAuthorization;

class TanggapanPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user)
    {
        return $user->isAdmin() || $user->isPetugas();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Tanggapan $tanggapan)
    {
        return $user->isAdmin() || ($user->isPetugas() && $user->id === $tanggapan->user_id);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Tanggapan $tanggapan)
    {
        return $user->isAdmin();
    }
}
