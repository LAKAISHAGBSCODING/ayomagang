<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UlasanController extends Controller
{
    public function index(): View
    {
        return view('admin.ulasan', [
            'ulasan' => Ulasan::with(['magang.peserta', 'magang.lowongan'])->latest()->paginate(20),
        ]);
    }

    /** Tampilkan atau sembunyikan ulasan dari halaman publik. */
    public function update(Ulasan $ulasan): RedirectResponse
    {
        $ulasan->update(['is_tampil' => ! $ulasan->is_tampil]);

        return back()->with('sukses', $ulasan->is_tampil ? 'Ulasan ditampilkan.' : 'Ulasan disembunyikan.');
    }
}
