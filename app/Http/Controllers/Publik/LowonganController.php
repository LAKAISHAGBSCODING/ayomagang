<?php

namespace App\Http\Controllers\Publik;

use App\Enums\StatusLowongan;
use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LowonganController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'kota' => ['nullable', 'string', 'max:100'],
            'sistem_kerja' => ['nullable', 'string', 'max:20'],
            'dibayar' => ['nullable', 'boolean'],
            'kampus' => ['nullable', 'boolean'],
            'kelompok' => ['nullable', 'boolean'],
        ]);

        return view('publik.lowongan.index', [
            'lowongan' => Lowongan::terbuka()->saring($filter)->with('perusahaan')
                ->latest()->paginate(12)->withQueryString(),
            'daftarKota' => Lowongan::terbuka()->distinct()->orderBy('kota')->pluck('kota'),
            'filter' => $filter,
        ]);
    }

    public function show(Lowongan $lowongan): View
    {
        $lowongan->load('perusahaan');

        abort_if($lowongan->status === StatusLowongan::Draf || ! $lowongan->perusahaan->isDisetujui(), 404);

        return view('publik.lowongan.show', [
            'lowongan' => $lowongan,
            'sisaKuota' => $lowongan->sisaKuota(),
            'rating' => $lowongan->perusahaan->ulasan()->where('is_tampil', true)->avg('rating'),
        ]);
    }
}
