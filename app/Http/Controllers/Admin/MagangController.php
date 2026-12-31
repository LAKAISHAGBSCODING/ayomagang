<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Enums\StatusMagang;
use App\Http\Controllers\Controller;
use App\Models\Magang;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Admin melihat siapa yang sedang magang dan bisa memindahkan pembimbingnya. */
class MagangController extends Controller
{
    public function index(): View
    {
        return view('admin.magang', [
            'magang' => Magang::where('status', StatusMagang::Aktif)
                ->with(['peserta.profil', 'lowongan', 'pembimbing'])
                ->orderBy('tanggal_selesai')->paginate(20),
            'tim' => User::pembimbingAktif()->get(),
        ]);
    }

    public function update(Request $request, Magang $magang): RedirectResponse
    {
        abort_unless($magang->isAktif(), 403);

        $magang->update($request->validate([
            'pembimbing_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', Role::Pembimbing->value)->where('is_aktif', true),
            ],
        ]));

        return back()->with('sukses', 'Pembimbing diganti.');
    }
}
