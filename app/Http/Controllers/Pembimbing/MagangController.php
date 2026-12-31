<?php

namespace App\Http\Controllers\Pembimbing;

use App\Enums\StatusMagang;
use App\Http\Controllers\Controller;
use App\Models\Magang;
use App\Services\AbsensiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MagangController extends Controller
{
    public function index(Request $request): View
    {
        $status = StatusMagang::tryFrom($request->string('status')->toString()) ?? StatusMagang::Aktif;
        $semua = $request->boolean('semua');

        return view('pembimbing.magang.index', [
            'magang' => Magang::where('perusahaan_id', $request->user()->perusahaan_id)
                ->where('status', $status)
                ->unless($semua, fn ($q) => $q->where('pembimbing_id', $request->user()->id))
                ->with(['peserta.profil', 'lowongan', 'pembimbing'])
                ->orderBy('tanggal_selesai')->paginate(15)->withQueryString(),
            'status' => $status,
            'semua' => $semua,
        ]);
    }

    public function show(Request $request, Magang $magang, AbsensiService $absensiService): View
    {
        Gate::authorize('lihat', $magang);

        $magang->load(['peserta.profil', 'lowongan', 'perusahaan', 'pembimbing', 'penilaian']);

        return view('pembimbing.magang.show', [
            'magang' => $magang,
            'rekap' => $absensiService->rekap($magang),
            'absensi' => $magang->absensi()->latest('tanggal')->limit(30)->get(),
            'logbook' => $magang->logbook()->with('komentar.user')->latest('tanggal')->limit(30)->get(),
            'tim' => $request->user()->perusahaan->pembimbing()->where('is_aktif', true)->orderBy('name')->get(),
        ]);
    }

    /** Akhiri magang: selesai (wajib sudah dinilai) atau berhenti di tengah jalan. */
    public function update(Request $request, Magang $magang): RedirectResponse
    {
        Gate::authorize('bimbing', $magang);
        abort_unless($magang->isAktif(), 403);

        $data = $request->validate([
            'status' => ['required', Rule::enum(StatusMagang::class)->except(StatusMagang::Aktif)],
        ]);

        if ($data['status'] === StatusMagang::Selesai->value && $magang->penilaian === null) {
            return back()->with('gagal', 'Isi penilaian dulu sebelum menyelesaikan magang.');
        }

        $magang->update($data);

        return back()->with('sukses', 'Status magang diperbarui.');
    }

    public function gantiPembimbing(Request $request, Magang $magang): RedirectResponse
    {
        Gate::authorize('aturPembimbing', $magang);

        $magang->update($request->validate([
            'pembimbing_id' => [
                'required',
                Rule::exists('users', 'id')->where('perusahaan_id', $magang->perusahaan_id)->where('is_aktif', true),
            ],
        ]));

        return back()->with('sukses', 'Pembimbing diganti.');
    }
}
