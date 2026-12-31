<?php

namespace App\Http\Controllers\Pembimbing;

use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Http\Requests\SeleksiRequest;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Services\PendaftaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function index(Request $request): View
    {
        $status = StatusPendaftaran::tryFrom($request->string('status')->toString());

        return view('pembimbing.pendaftaran.index', [
            'pendaftaran' => Pendaftaran::query()
                ->when($status, fn ($q) => $q->where('status', $status))
                ->with(['ketua.profil', 'anggota'])
                ->latest()->paginate(15)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(Pendaftaran $pendaftaran): View
    {
        Gate::authorize('kelola', $pendaftaran);

        return view('pembimbing.pendaftaran.show', [
            'pendaftaran' => $pendaftaran->load(['anggota.user.profil', 'riwayat.user']),
            'tim' => User::pembimbingAktif()->get(),
        ]);
    }

    /** Proses seleksi: tinjau, jadwalkan wawancara, terima, atau tolak. */
    public function update(SeleksiRequest $request, Pendaftaran $pendaftaran, PendaftaranService $pendaftaranService): RedirectResponse
    {
        Gate::authorize('kelola', $pendaftaran);

        $status = $request->enum('status', StatusPendaftaran::class);
        $pendaftaranService->ubahStatus($pendaftaran, $status, $request->user(), $request->validated());

        return back()->with('sukses', "Status pendaftaran menjadi {$status->label()}.");
    }
}
