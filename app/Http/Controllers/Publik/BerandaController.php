<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(): View
    {
        return view('publik.beranda', [
            'lowongan' => Lowongan::terbuka()->with('perusahaan')->latest()->limit(6)->get(),
            'jumlah' => Lowongan::terbuka()->count(),
            'bidang' => Lowongan::terbuka()->select('bidang')->selectRaw('count(*) as total')
                ->groupBy('bidang')->orderByDesc('total')->limit(6)->pluck('total', 'bidang'),
        ]);
    }
}
