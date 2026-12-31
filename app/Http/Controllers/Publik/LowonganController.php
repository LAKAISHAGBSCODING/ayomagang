<?php

namespace App\Http\Controllers\Publik;

use App\Enums\StatusLowongan;
use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LowonganController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'bidang' => ['nullable', 'string', 'max:100'],
            'sistem_kerja' => ['nullable', 'string', 'max:20'],
            'dibayar' => ['nullable', 'boolean'],
            'kampus' => ['nullable', 'boolean'],
            'kelompok' => ['nullable', 'boolean'],
        ]);

        return view('publik.lowongan.index', [
            'lowongan' => Lowongan::terbuka()->saring($filter)
                ->latest()->paginate(12)->withQueryString(),
            'daftarBidang' => Lowongan::terbuka()->distinct()->orderBy('bidang')->pluck('bidang'),
            'filter' => $filter,
        ]);
    }

    public function show(Lowongan $lowongan): View
    {
        abort_if($lowongan->status === StatusLowongan::Draf, 404);

        return view('publik.lowongan.show', [
            'lowongan' => $lowongan,
            'sisaKuota' => $lowongan->sisaKuota(),
            'rating' => Ulasan::where('is_tampil', true)->avg('rating'),
        ]);
    }
}
