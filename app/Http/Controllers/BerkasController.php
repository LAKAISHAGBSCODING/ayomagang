<?php

namespace App\Http\Controllers;

use App\Enums\Konfirmasi;
use App\Enums\StatusLamaran;
use App\Models\Absensi;
use App\Models\Lamaran;
use App\Models\Logbook;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Semua file pribadi disimpan di storage privat dan hanya keluar lewat sini. */
class BerkasController extends Controller
{
    /** CV hanya bisa dibuka pemiliknya, atau pembimbing kalau dia melamar. */
    public function cv(Request $request, User $peserta): StreamedResponse
    {
        $user = $request->user();

        // Teman yang baru diajak dan belum setuju, CV-nya belum boleh dilihat.
        $dilamar = $user->isPembimbing() && Lamaran::query()
            ->whereHas('anggota', fn ($q) => $q->where('user_id', $peserta->id)->where('konfirmasi', Konfirmasi::Setuju))
            ->where('status', '!=', StatusLamaran::Dibatalkan)
            ->exists();

        abort_unless($user->is($peserta) || $dilamar, 403);

        return $this->kirim($peserta->profil?->cv_path);
    }

    public function surat(Lamaran $lamaran): StreamedResponse
    {
        Gate::authorize('lihat', $lamaran);

        return $this->kirim($lamaran->surat_pengantar_path);
    }

    public function absensi(Absensi $absensi): StreamedResponse
    {
        Gate::authorize('lihat', $absensi->magang);

        return $this->kirim($absensi->foto_path);
    }

    public function logbook(Logbook $logbook): StreamedResponse
    {
        Gate::authorize('lihat', $logbook->magang);

        return $this->kirim($logbook->foto_path);
    }

    private function kirim(?string $path): StreamedResponse
    {
        abort_if($path === null || ! Storage::exists($path), 404);

        return Storage::response($path, headers: [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=600',
        ]);
    }
}
