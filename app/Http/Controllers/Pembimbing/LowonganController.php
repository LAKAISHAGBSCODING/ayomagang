<?php

namespace App\Http\Controllers\Pembimbing;

use App\Enums\StatusLowongan;
use App\Http\Controllers\Controller;
use App\Http\Requests\LowonganRequest;
use App\Models\Lowongan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LowonganController extends Controller
{
    public function index(Request $request): View
    {
        return view('pembimbing.lowongan.index', [
            'lowongan' => Lowongan::where('perusahaan_id', $request->user()->perusahaan_id)
                ->withCount('lamaran')->latest()->paginate(15),
        ]);
    }

    public function create(Request $request): View
    {
        return view('pembimbing.lowongan.form', [
            'lowongan' => new Lowongan([
                'kota' => $request->user()->perusahaan->kota,
                'durasi_bulan' => 3,
                'kuota' => 1,
                'maks_anggota' => 1,
                'bisa_untuk_kampus' => true,
                'batas_lamar' => today()->addMonth(),
                'status' => StatusLowongan::Buka,
            ]),
        ]);
    }

    public function store(LowonganRequest $request): RedirectResponse
    {
        $data = $request->data();

        Lowongan::create([
            ...$data,
            'perusahaan_id' => $request->user()->perusahaan_id,
            'dibuat_oleh' => $request->user()->id,
            'slug' => Str::slug($data['judul']).'-'.Str::lower(Str::random(6)),
        ]);

        return redirect()->route('pembimbing.lowongan.index')->with('sukses', 'Lowongan tersimpan.');
    }

    public function edit(Lowongan $lowongan): View
    {
        Gate::authorize('kelola', $lowongan);

        return view('pembimbing.lowongan.form', ['lowongan' => $lowongan]);
    }

    public function update(LowonganRequest $request, Lowongan $lowongan): RedirectResponse
    {
        Gate::authorize('kelola', $lowongan);

        $lowongan->update($request->data());

        return redirect()->route('pembimbing.lowongan.index')->with('sukses', 'Lowongan diperbarui.');
    }

    public function destroy(Lowongan $lowongan): RedirectResponse
    {
        Gate::authorize('kelola', $lowongan);

        // Lowongan yang sudah dilamar tidak dihapus supaya riwayat pelamar tetap ada.
        if ($lowongan->lamaran()->exists()) {
            return back()->with('gagal', 'Lowongan ini sudah punya pelamar. Tutup saja lowongannya.');
        }

        $lowongan->delete();

        return redirect()->route('pembimbing.lowongan.index')->with('sukses', 'Lowongan dihapus.');
    }
}
