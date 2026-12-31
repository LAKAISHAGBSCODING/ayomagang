<?php

namespace App\Policies;

use App\Models\Magang;
use App\Models\User;

class MagangPolicy
{
    /** Peserta yang bersangkutan, atau pembimbing mana pun. */
    public function lihat(User $user, Magang $magang): bool
    {
        return $this->ikuti($user, $magang) || $user->isPembimbing();
    }

    /** Aksi milik peserta: absen, logbook, ulasan. */
    public function ikuti(User $user, Magang $magang): bool
    {
        return $magang->peserta_id === $user->id;
    }

    /** Aksi milik pembimbing yang ditugaskan: komentar, nilai, selesaikan. */
    public function bimbing(User $user, Magang $magang): bool
    {
        return $user->isPembimbing() && $magang->pembimbing_id === $user->id;
    }
}
