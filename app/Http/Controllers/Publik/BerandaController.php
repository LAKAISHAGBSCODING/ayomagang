<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(): View
    {
        $ulasan = Ulasan::where('is_tampil', true);

        return view('publik.beranda', [
            'rating' => (clone $ulasan)->avg('rating'),
            'ulasan' => $ulasan->with('magang.peserta')->latest()->limit(4)->get(),
        ]);
    }
}
