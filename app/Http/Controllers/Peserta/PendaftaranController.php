<?php

namespace App\Http\Controllers\Peserta;

use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Http\Requests\PendaftaranRequest;
use App\Models\Instansi;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Services\PendaftaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function __construct(private PendaftaranService $pendaftaranService) {}

    public function index(Request $request): View
    {
        return view('peserta.pendaftaran.index', [
            'pendaftaran' => Pendaftaran::milikPeserta($request->user())
                ->with('anggota')->latest()->paginate(10),
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user()->load('profil');

        // Satu peserta cukup punya satu pendaftaran yang berjalan.
        $masihDiproses = Pendaftaran::milikPeserta($user)->whereIn('status', StatusPendaftaran::yangBerjalan())->exists();

        if ($masihDiproses || $user->magangAktif() !== null) {
            return redirect()->route('peserta.pendaftaran.index')->with('info', 'Kamu sudah terdaftar.');
        }

        return view('peserta.pendaftaran.create', ['user' => $user]);
    }

    public function store(PendaftaranRequest $request): RedirectResponse
    {
        abort_unless(Instansi::utama()->is_pendaftaran_buka, 403);

        $pendaftaran = $this->pendaftaranService->kirim(
            ketua: $request->user(),
            data: $request->validated(),
            teman: User::whereIn('email', $request->validated('anggota') ?? [])->get(),
            surat: $request->file('surat_pengantar'),
        );

        // Data diri di formulir sekaligus memperbarui profil.
        $request->user()->update($request->safe()->only('no_hp'));
        $profil = $request->user()->profil()->updateOrCreate([], $request->safe()->only(['kampus', 'jurusan', 'nim']));

        if ($request->hasFile('cv')) {
            $profil->gantiCv($request->file('cv'));
        }

        return redirect()->route('peserta.pendaftaran.show', $pendaftaran)->with('sukses', 'Pendaftaran terkirim.');
    }

    public function show(Pendaftaran $pendaftaran): View
    {
        Gate::authorize('lihat', $pendaftaran);

        return view('peserta.pendaftaran.show', [
            'pendaftaran' => $pendaftaran->load(['anggota.user', 'riwayat']),
        ]);
    }

    /** Membatalkan pendaftaran. Datanya tidak dihapus, hanya statusnya yang berubah. */
    public function destroy(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        Gate::authorize('batalkan', $pendaftaran);

        $this->pendaftaranService->ubahStatus($pendaftaran, StatusPendaftaran::Dibatalkan, $request->user());

        return back()->with('sukses', 'Pendaftaran dibatalkan.');
    }
}
