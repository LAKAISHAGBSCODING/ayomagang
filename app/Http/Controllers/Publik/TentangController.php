<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\View\View;

/** Profil instansi dan ulasan alumni magangnya. */
class TentangController extends Controller
{
    public function __invoke(): View
    {
        $ulasan = Ulasan::where('is_tampil', true);

        return view('publik.tentang', [
            'rating' => (clone $ulasan)->avg('rating'),
            'ulasan' => $ulasan->with(['magang.peserta', 'magang.lowongan'])->latest()->paginate(10),
        ]);
    }
}
