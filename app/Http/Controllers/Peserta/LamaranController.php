<?php

namespace App\Http\Controllers\Peserta;

use App\Enums\StatusLamaran;
use App\Http\Controllers\Controller;
use App\Http\Requests\LamaranRequest;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\User;
use App\Services\LamaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LamaranController extends Controller
{
    public function __construct(private LamaranService $lamaranService) {}

    public function index(Request $request): View
    {
        return view('peserta.lamaran.index', [
            'lamaran' => Lamaran::milikPeserta($request->user())
                ->with(['lowongan.perusahaan', 'anggota'])->latest()->paginate(10),
        ]);
    }

    public function create(Request $request, Lowongan $lowongan): View|RedirectResponse
    {
        abort_unless($lowongan->isTerbuka(), 404);

        if (! $request->user()->punyaCv()) {
            return redirect()->route('profil.edit')->with('info', 'Unggah CV dulu, baru bisa melamar.');
        }

        return view('peserta.lamaran.create', ['lowongan' => $lowongan]);
    }

    public function store(LamaranRequest $request, Lowongan $lowongan): RedirectResponse
    {
        abort_unless($lowongan->isTerbuka(), 404);
        abort_unless($request->user()->punyaCv(), 403);

        $lamaran = $this->lamaranService->kirim(
            lowongan: $lowongan,
            ketua: $request->user(),
            data: $request->validated(),
            teman: User::whereIn('email', $request->validated('anggota') ?? [])->get(),
            surat: $request->file('surat_pengantar'),
        );

        return redirect()->route('peserta.lamaran.show', $lamaran)->with('sukses', 'Lamaran terkirim.');
    }

    public function show(Lamaran $lamaran): View
    {
        Gate::authorize('lihat', $lamaran);

        return view('peserta.lamaran.show', [
            'lamaran' => $lamaran->load(['lowongan.perusahaan', 'anggota.user', 'riwayat']),
        ]);
    }

    /** Membatalkan lamaran. Datanya tidak dihapus, hanya statusnya yang berubah. */
    public function destroy(Request $request, Lamaran $lamaran): RedirectResponse
    {
        Gate::authorize('batalkan', $lamaran);

        $this->lamaranService->ubahStatus($lamaran, StatusLamaran::Dibatalkan, $request->user());

        return back()->with('sukses', 'Lamaran dibatalkan.');
    }
}
