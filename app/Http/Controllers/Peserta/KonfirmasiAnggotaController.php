<?php

namespace App\Http\Controllers\Peserta;

use App\Enums\Konfirmasi;
use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/** Teman yang diajak satu kelompok harus setuju dulu sebelum ikut diproses. */
class KonfirmasiAnggotaController extends Controller
{
    public function update(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        Gate::authorize('konfirmasi', $pendaftaran);

        $data = $request->validate([
            'konfirmasi' => ['required', Rule::enum(Konfirmasi::class)->except(Konfirmasi::Menunggu)],
        ]);

        if ($data['konfirmasi'] === Konfirmasi::Setuju->value && ! $request->user()->punyaCv()) {
            return redirect()->route('profil.edit')->with('info', 'Unggah CV dulu, baru bisa bergabung.');
        }

        $pendaftaran->anggota()->where('user_id', $request->user()->id)->update($data);

        return back()->with('sukses', 'Jawaban kamu tersimpan.');
    }
}
