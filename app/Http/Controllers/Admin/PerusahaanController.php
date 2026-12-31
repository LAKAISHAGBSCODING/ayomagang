<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPerusahaan;
use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PerusahaanController extends Controller
{
    public function index(Request $request): View
    {
        $status = StatusPerusahaan::tryFrom($request->string('status')->toString());

        return view('admin.perusahaan.index', [
            'perusahaan' => Perusahaan::when($status, fn ($q) => $q->where('status', $status))
                ->withCount(['lowongan', 'pembimbing'])->latest()->paginate(15)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(Perusahaan $perusahaan): View
    {
        return view('admin.perusahaan.show', [
            'perusahaan' => $perusahaan->load('pemilik')->loadCount(['lowongan', 'pembimbing', 'magang']),
        ]);
    }

    /** Setujui atau tolak pendaftaran perusahaan. */
    public function update(Request $request, Perusahaan $perusahaan): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(StatusPerusahaan::class)->except(StatusPerusahaan::Menunggu)],
            'catatan_verifikasi' => ['nullable', 'required_if:status,ditolak', 'string', 'max:255'],
        ]);

        $perusahaan->update([
            'status' => $data['status'],
            'catatan_verifikasi' => $data['catatan_verifikasi'] ?? null,
        ]);

        return back()->with('sukses', 'Status perusahaan diperbarui.');
    }
}
