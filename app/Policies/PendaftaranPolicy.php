<?php

namespace App\Policies;

use App\Enums\Konfirmasi;
use App\Models\Pendaftaran;
use App\Models\User;

class PendaftaranPolicy
{
    public function lihat(User $user, Pendaftaran $pendaftaran): bool
    {
        return $this->ikut($user, $pendaftaran) || $this->kelola($user, $pendaftaran);
    }

    /** Semua pembimbing boleh menyeleksi pendaftar. */
    public function kelola(User $user, Pendaftaran $pendaftaran): bool
    {
        return $user->isPembimbing();
    }

    /** Hanya ketua yang boleh membatalkan, selama proses belum selesai. */
    public function batalkan(User $user, Pendaftaran $pendaftaran): bool
    {
        return $pendaftaran->ketua_id === $user->id && ! $pendaftaran->status->isFinal();
    }

    /** Anggota menjawab ajakan bergabung dalam kelompok. */
    public function konfirmasi(User $user, Pendaftaran $pendaftaran): bool
    {
        return ! $pendaftaran->status->isFinal()
            && $pendaftaran->anggota()
                ->where('user_id', $user->id)
                ->where('konfirmasi', Konfirmasi::Menunggu)
                ->exists();
    }

    private function ikut(User $user, Pendaftaran $pendaftaran): bool
    {
        return $pendaftaran->anggota()->where('user_id', $user->id)->exists();
    }
}
