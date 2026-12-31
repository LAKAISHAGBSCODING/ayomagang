<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Http\Requests\AturanAbsenRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Lokasi kantor, radius, jam, dan hari kerja. Setiap perusahaan bisa berbeda. */
class AturanAbsenController extends Controller
{
    public function edit(Request $request): View
    {
        abort_unless($request->user()->isPemilikPerusahaan(), 403);

        return view('pembimbing.aturan-absen', ['perusahaan' => $request->user()->perusahaan]);
    }

    public function update(AturanAbsenRequest $request): RedirectResponse
    {
        abort_unless($request->user()->isPemilikPerusahaan(), 403);

        $data = $request->validated();
        // Checkbox mengirim teks, jadi diubah dulu menjadi angka.
        $data['hari_kerja'] = array_map('intval', $data['hari_kerja']);
        $data['hari_wfh'] = array_map('intval', $data['hari_wfh'] ?? []);

        $request->user()->perusahaan->update($data);

        return back()->with('sukses', 'Aturan absen tersimpan.');
    }
}
