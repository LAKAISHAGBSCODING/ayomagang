<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use Illuminate\View\View;

class PerusahaanController extends Controller
{
    public function show(Perusahaan $perusahaan): View
    {
        abort_unless($perusahaan->isDisetujui(), 404);

        $ulasan = $perusahaan->ulasan()->where('is_tampil', true);

        return view('publik.perusahaan', [
            'perusahaan' => $perusahaan,
            'lowongan' => $perusahaan->lowongan()->terbuka()->with('perusahaan')->latest()->get(),
            'rating' => (clone $ulasan)->avg('rating'),
            'ulasan' => $ulasan->with(['magang.peserta', 'magang.lowongan'])->latest()->paginate(10),
        ]);
    }
}
