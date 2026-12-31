<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AturanAbsenRequest;
use App\Models\Instansi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Lokasi kantor, radius, jam, dan hari kerja. */
class AturanAbsenController extends Controller
{
    public function edit(): View
    {
        return view('admin.aturan-absen', ['instansi' => Instansi::utama()]);
    }

    public function update(AturanAbsenRequest $request): RedirectResponse
    {
        $data = $request->validated();
        // Checkbox mengirim teks, jadi diubah dulu menjadi angka.
        $data['hari_kerja'] = array_map('intval', $data['hari_kerja']);
        $data['hari_wfh'] = array_map('intval', $data['hari_wfh'] ?? []);

        Instansi::utama()->update($data);

        return back()->with('sukses', 'Aturan absen tersimpan.');
    }
}
