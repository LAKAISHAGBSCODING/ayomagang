<?php

namespace App\Http\Controllers\Pembimbing;

use App\Enums\StatusMagang;
use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Logbook;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $bimbingan = $user->bimbingan()->where('status', StatusMagang::Aktif)
            ->with('peserta.profil')->orderBy('tanggal_selesai')->get();

        return view('pembimbing.dashboard', [
            'user' => $user,
            'bimbingan' => $bimbingan,
            // keyBy supaya di tampilan tinggal dicari lewat id magang.
            'absenHariIni' => Absensi::whereIn('magang_id', $bimbingan->pluck('id'))
                ->whereDate('tanggal', today())->get()->keyBy('magang_id'),
            'logbookTerbaru' => Logbook::whereIn('magang_id', $bimbingan->pluck('id'))
                ->with('magang.peserta')->withCount('komentar')->latest('id')->limit(5)->get(),
            'pendaftaranBaru' => Pendaftaran::where('status', StatusPendaftaran::Dikirim)->count(),
            'wawancara' => Pendaftaran::where('status', StatusPendaftaran::Wawancara)
                ->where('wawancara_pada', '>=', today())
                ->with('ketua.profil')->orderBy('wawancara_pada')->limit(5)->get(),
        ]);
    }
}
