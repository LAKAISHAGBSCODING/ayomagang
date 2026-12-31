<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Http\Requests\PenilaianRequest;
use App\Models\Magang;
use App\Models\Penilaian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class PenilaianController extends Controller
{
    /** Simpan nilai. Bisa diubah selama magang belum diselesaikan. */
    public function update(PenilaianRequest $request, Magang $magang): RedirectResponse
    {
        Gate::authorize('bimbing', $magang);
        abort_unless($magang->isAktif(), 403);

        // Nilai akhir = rata-rata semua aspek.
        $nilai = $request->safe()->only(array_keys(Penilaian::ASPEK));
        $nilaiAkhir = round(array_sum($nilai) / count($nilai), 2);

        $magang->penilaian()->updateOrCreate([], [
            ...$request->validated(),
            'nilai_akhir' => $nilaiAkhir,
            'dinilai_oleh' => $request->user()->id,
        ]);

        return back()->with('sukses', "Nilai tersimpan. Nilai akhir: {$nilaiAkhir}.");
    }
}
