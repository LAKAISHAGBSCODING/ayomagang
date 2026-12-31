<?php

namespace App\Http\Controllers\Pembimbing;

use App\Enums\StatusLamaran;
use App\Enums\StatusLowongan;
use App\Enums\StatusMagang;
use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Lamaran;
use App\Models\Logbook;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user()->load('perusahaan');

        if ($user->perusahaan === null) {
            return view('pembimbing.dashboard', ['user' => $user]);
        }

        $bimbingan = $user->bimbingan()->where('status', StatusMagang::Aktif)
            ->with(['peserta', 'lowongan'])->orderBy('tanggal_selesai')->get();

        $lamaran = Lamaran::milikPerusahaan($user->perusahaan_id);

        return view('pembimbing.dashboard', [
            'user' => $user,
            'bimbingan' => $bimbingan,
            // keyBy supaya di tampilan tinggal dicari lewat id magang.
            'absenHariIni' => Absensi::whereIn('magang_id', $bimbingan->pluck('id'))
                ->whereDate('tanggal', today())->get()->keyBy('magang_id'),
            'logbookTerbaru' => Logbook::whereIn('magang_id', $bimbingan->pluck('id'))
                ->with('magang.peserta')->withCount('komentar')->latest('id')->limit(5)->get(),
            'lamaranBaru' => (clone $lamaran)->where('status', StatusLamaran::Dikirim)->count(),
            'wawancara' => (clone $lamaran)->where('status', StatusLamaran::Wawancara)
                ->where('wawancara_pada', '>=', today())
                ->with(['ketua', 'lowongan'])->orderBy('wawancara_pada')->limit(5)->get(),
            'lowonganBuka' => Lowongan::where('perusahaan_id', $user->perusahaan_id)
                ->where('status', StatusLowongan::Buka)->count(),
        ]);
    }
}
