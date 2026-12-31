<?php

namespace App\Http\Controllers\Peserta;

use App\Enums\StatusMagang;
use App\Http\Controllers\Controller;
use App\Http\Requests\UlasanRequest;
use App\Models\Magang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

/** Hanya alumni yang magangnya selesai yang bisa mengulas. */
class UlasanController extends Controller
{
    public function store(UlasanRequest $request, Magang $magang): RedirectResponse
    {
        Gate::authorize('ikuti', $magang);
        abort_unless($magang->status === StatusMagang::Selesai, 403);

        // Kalau sudah pernah mengulas, ulasannya diperbarui.
        $magang->ulasan()->updateOrCreate([], [
            'perusahaan_id' => $magang->perusahaan_id,
            'rating' => $request->validated('rating'),
            'isi' => $request->validated('isi'),
            'is_anonim' => $request->boolean('is_anonim'),
        ]);

        return back()->with('sukses', 'Terima kasih, ulasan kamu tersimpan.');
    }
}
