<?php

namespace App\Http\Controllers\Pembimbing;

use App\Enums\StatusLamaran;
use App\Http\Controllers\Controller;
use App\Http\Requests\SeleksiRequest;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Services\LamaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LamaranController extends Controller
{
    public function index(Request $request): View
    {
        $status = StatusLamaran::tryFrom($request->string('status')->toString());
        $lowonganId = $request->integer('lowongan') ?: null;

        return view('pembimbing.lamaran.index', [
            'lamaran' => Lamaran::milikPerusahaan($request->user()->perusahaan_id)
                ->when($status, fn ($q) => $q->where('status', $status))
                ->when($lowonganId, fn ($q) => $q->where('lowongan_id', $lowonganId))
                ->with(['ketua.profil', 'lowongan', 'anggota'])
                ->latest()->paginate(15)->withQueryString(),
            'daftarLowongan' => Lowongan::where('perusahaan_id', $request->user()->perusahaan_id)
                ->orderBy('judul')->pluck('judul', 'id'),
            'status' => $status,
            'lowonganId' => $lowonganId,
        ]);
    }

    public function show(Request $request, Lamaran $lamaran): View
    {
        Gate::authorize('kelola', $lamaran);

        return view('pembimbing.lamaran.show', [
            'lamaran' => $lamaran->load(['lowongan', 'anggota.user.profil', 'riwayat.user']),
            'sisaKuota' => $lamaran->lowongan->sisaKuota(),
            'tim' => $request->user()->perusahaan->pembimbing()->where('is_aktif', true)->orderBy('name')->get(),
        ]);
    }

    /** Proses seleksi: tinjau, jadwalkan wawancara, terima, atau tolak. */
    public function update(SeleksiRequest $request, Lamaran $lamaran, LamaranService $lamaranService): RedirectResponse
    {
        Gate::authorize('kelola', $lamaran);

        $status = $request->enum('status', StatusLamaran::class);
        $lamaranService->ubahStatus($lamaran, $status, $request->user(), $request->validated());

        return back()->with('sukses', "Status lamaran menjadi {$status->label()}.");
    }
}
