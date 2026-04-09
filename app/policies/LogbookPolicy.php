<?php

namespace App\Policies;

use App\Models\Logbook;
use App\Models\User;

class LogbookPolicy
{
    /**
     * Staff hanya bisa membuat logbook untuk dirinya sendiri
     * dan hanya jika belum ada logbook di tanggal tersebut.
     */
    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    /**
     * Hanya pemilik logbook (staff) yang boleh melihat detail.
     * Verifier yang ditugaskan juga boleh melihat.
     * Admin selalu boleh.
     */
    public function view(User $user, Logbook $logbook): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isStaff()) {
            return $logbook->user_id === $user->id;
        }

        if ($user->isVerifier()) {
            return $logbook->user->assignedVerifiers()
                ->where('users.id', $user->id)
                ->exists();
        }

        return false;
    }

    /**
     * Logbook hanya bisa diupdate jika BELUM di-submit
     * (status masih draft / belum ada status — karena kita langsung submit).
     * Setelah submit, LOCKED.
     */
    public function update(User $user, Logbook $logbook): bool
    {
        return $user->isStaff()
            && $logbook->user_id === $user->id
            && ! $logbook->isLocked();
    }

    /**
     * Hanya verifier yang ditugaskan bisa verifikasi,
     * dan hanya logbook berstatus 'submitted'.
     */
    public function verify(User $user, Logbook $logbook): bool
    {
        if (! $user->isVerifier()) {
            return false;
        }

        if (! $logbook->isSubmitted()) {
            return false;
        }

        // Pastikan verifier ini memang ditugaskan untuk staff tersebut
        return $logbook->user->assignedVerifiers()
            ->where('users.id', $user->id)
            ->exists();
    }
}
