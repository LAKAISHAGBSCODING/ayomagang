<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Daftar magang peserta beserta nilai dan laporannya. */
class MagangController extends Controller
{
    public function index(Request $request): View
    {
        return view('peserta.magang', [
            'magang' => $request->user()->magang()
                ->with(['perusahaan', 'lowongan', 'pembimbing', 'penilaian', 'ulasan'])
                ->latest('tanggal_mulai')->get(),
        ]);
    }
}
