<?php

namespace App\Policies;

use App\Enums\Konfirmasi;
use App\Models\Lamaran;
use App\Models\User;

class LamaranPolicy
{
    public function lihat(User $user, Lamaran $lamaran): bool
    {
        return $this->ikut($user, $lamaran) || $this->kelola($user, $lamaran);
    }

    /** Semua pembimbing boleh menyeleksi pelamar. */
    public function kelola(User $user, Lamaran $lamaran): bool
    {
        return $user->isPembimbing();
    }

    /** Hanya ketua yang boleh membatalkan, selama proses belum selesai. */
    public function batalkan(User $user, Lamaran $lamaran): bool
    {
        return $lamaran->ketua_id === $user->id && ! $lamaran->status->isFinal();
    }

    /** Anggota menjawab ajakan bergabung dalam kelompok. */
    public function konfirmasi(User $user, Lamaran $lamaran): bool
    {
        return ! $lamaran->status->isFinal()
            && $lamaran->anggota()
                ->where('user_id', $user->id)
                ->where('konfirmasi', Konfirmasi::Menunggu)
                ->exists();
    }

    private function ikut(User $user, Lamaran $lamaran): bool
    {
        return $lamaran->anggota()->where('user_id', $user->id)->exists();
    }
}
