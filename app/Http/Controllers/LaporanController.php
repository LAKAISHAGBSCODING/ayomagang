<?php

namespace App\Http\Controllers;

use App\Models\Magang;
use App\Services\AbsensiService;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /** Laporan siap cetak / simpan PDF: identitas, rekap absen, nilai, dan logbook. */
    public function show(Magang $magang, AbsensiService $absensiService): View
    {
        Gate::authorize('lihat', $magang);

        $magang->load(['peserta.profil', 'pembimbing', 'perusahaan', 'lowongan', 'penilaian']);

        return view('laporan', [
            'magang' => $magang,
            'rekap' => $absensiService->rekap($magang),
            'absensi' => $magang->absensi()->orderBy('tanggal')->get(),
            'logbook' => $magang->logbook()->orderBy('tanggal')->get(),
        ]);
    }
}
