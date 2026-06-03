<?php

namespace App\Policies;

use App\Models\Nilai;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class NilaiPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isGuru();
    }

    public function view(User $user, Nilai $nilai): bool
    {
        return $user->isAdmin() || $this->milikGuru($user, $nilai);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isGuru();
    }

    public function update(User $user, Nilai $nilai): bool
    {
        return $user->isAdmin() || $this->milikGuru($user, $nilai);
    }

    public function delete(User $user, Nilai $nilai): bool
    {
        return $user->isAdmin() || $this->milikGuru($user, $nilai);
    }

    /** Apakah baris nilai ini milik mapel guru yang login. */
    private function milikGuru(User $user, Nilai $nilai): bool
    {
        return $user->isGuru() && $user->guru?->id === $nilai->guru_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Nilai $nilai): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Nilai $nilai): bool
    {
        return false;
    }
}
