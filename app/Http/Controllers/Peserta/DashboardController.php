<?php

namespace App\Http\Controllers\Peserta;

use App\Enums\Konfirmasi;
use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Services\AbsensiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, AbsensiService $absensiService): View
    {
        $user = $request->user()->load('profil');
        $magang = $user->magangAktif()?->load('pembimbing');

        return view('peserta.dashboard', [
            'user' => $user,
            'magang' => $magang,
            'absenHariIni' => $magang ? $absensiService->hariIni($magang) : null,
            'rekap' => $magang ? $absensiService->rekap($magang) : null,
            'logbookHariIni' => $magang?->logbook()->whereDate('tanggal', today())->first(),
            'jumlahLogbook' => $magang?->logbook()->count() ?? 0,
            'pendaftaran' => Pendaftaran::milikPeserta($user)->whereIn('status', StatusPendaftaran::yangBerjalan())
                ->latest()->limit(5)->get(),
            'ajakan' => Pendaftaran::whereIn('status', StatusPendaftaran::yangBerjalan())
                ->whereHas('anggota', fn ($q) => $q->where('user_id', $user->id)->where('konfirmasi', Konfirmasi::Menunggu))
                ->with('ketua')->get(),
        ]);
    }
}
