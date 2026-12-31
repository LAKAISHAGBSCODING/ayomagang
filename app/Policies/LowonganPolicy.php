<?php

namespace App\Policies;

use App\Models\Lowongan;
use App\Models\User;

class LowonganPolicy
{
    /** Pembimbing hanya boleh mengelola lowongan perusahaannya sendiri. */
    public function kelola(User $user, Lowongan $lowongan): bool
    {
        return $user->isPembimbing() && $user->perusahaan_id === $lowongan->perusahaan_id;
    }
}
