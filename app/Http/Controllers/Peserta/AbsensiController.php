<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\AbsenMasukRequest;
use App\Services\AbsensiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function __construct(private AbsensiService $absensiService) {}

    public function index(Request $request): View
    {
        $magang = $request->user()->magangAktif()?->load('perusahaan');

        return view('peserta.absensi', [
            'magang' => $magang,
            'hariIni' => $magang ? $this->absensiService->hariIni($magang) : null,
            'rekap' => $magang ? $this->absensiService->rekap($magang) : null,
            'riwayat' => $magang?->absensi()->latest('tanggal')->paginate(15),
        ]);
    }

    /** Absen masuk, izin, atau sakit. */
    public function store(AbsenMasukRequest $request): RedirectResponse
    {
        $magang = $request->user()->magangAktif() ?? abort(403);

        $this->absensiService->masuk($magang, $request->validated(), $request->file('foto'));

        return back()->with('sukses', 'Absen hari ini tercatat.');
    }

    /** Absen pulang. */
    public function update(Request $request): RedirectResponse
    {
        $magang = $request->user()->magangAktif() ?? abort(403);

        $this->absensiService->pulang($magang);

        return back()->with('sukses', 'Absen pulang tercatat.');
    }
}
