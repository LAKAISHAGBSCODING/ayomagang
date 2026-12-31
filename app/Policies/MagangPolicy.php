<?php

namespace App\Policies;

use App\Models\Magang;
use App\Models\User;

class MagangPolicy
{
    /** Peserta yang bersangkutan, atau pembimbing dari perusahaan yang sama. */
    public function lihat(User $user, Magang $magang): bool
    {
        return $this->ikuti($user, $magang)
            || ($user->isPembimbing() && $user->perusahaan_id === $magang->perusahaan_id);
    }

    /** Aksi milik peserta: absen, logbook, ulasan. */
    public function ikuti(User $user, Magang $magang): bool
    {
        return $magang->peserta_id === $user->id;
    }

    /** Aksi milik pembimbing yang ditugaskan: komentar, nilai, selesaikan. */
    public function bimbing(User $user, Magang $magang): bool
    {
        return $magang->pembimbing_id === $user->id && $user->perusahaan_id === $magang->perusahaan_id;
    }

    /** Hanya pemilik perusahaan yang boleh mengganti pembimbing. */
    public function aturPembimbing(User $user, Magang $magang): bool
    {
        return $user->perusahaan_id === $magang->perusahaan_id && $user->isPemilikPerusahaan();
    }
}
