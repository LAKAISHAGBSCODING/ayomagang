<?php

namespace App\Http\Controllers\Pembimbing;

use App\Enums\StatusPerusahaan;
use App\Http\Controllers\Controller;
use App\Http\Requests\PerusahaanRequest;
use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PerusahaanController extends Controller
{
    public function edit(Request $request): View
    {
        return view('pembimbing.perusahaan', [
            'perusahaan' => $request->user()->perusahaan ?? new Perusahaan,
            'bolehUbah' => $this->bolehUbah($request->user()),
        ]);
    }

    /** Simpan data perusahaan. Kalau belum punya, sekaligus mendaftarkan yang baru. */
    public function update(PerusahaanRequest $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($this->bolehUbah($user), 403);

        if ($user->perusahaan === null) {
            $this->daftarkan($user, $request->validated());

            return back()->with('sukses', 'Perusahaan terdaftar dan sedang menunggu verifikasi admin.');
        }

        $data = $request->validated();

        // Data yang ditolak otomatis diajukan ulang setelah diperbaiki.
        if ($user->perusahaan->status === StatusPerusahaan::Ditolak) {
            $data['status'] = StatusPerusahaan::Menunggu;
            $data['catatan_verifikasi'] = null;
        }

        $user->perusahaan->update($data);

        return back()->with('sukses', 'Data perusahaan tersimpan.');
    }

    /** @param array<string, mixed> $data */
    private function daftarkan(User $user, array $data): void
    {
        DB::transaction(function () use ($user, $data) {
            $perusahaan = Perusahaan::create([
                ...$data,
                'pemilik_id' => $user->id,
                'slug' => Str::slug($data['nama']).'-'.Str::lower(Str::random(5)),
                'status' => StatusPerusahaan::Menunggu,
                'hari_kerja' => [1, 2, 3, 4, 5],
                'hari_wfh' => [],
            ]);

            $user->update(['perusahaan_id' => $perusahaan->id]);
        });
    }

    private function bolehUbah(User $user): bool
    {
        return $user->perusahaan === null || $user->isPemilikPerusahaan();
    }
}
