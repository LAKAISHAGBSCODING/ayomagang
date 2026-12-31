<?php

namespace App\Http\Controllers\Pembimbing;

use App\Enums\Role;
use App\Enums\StatusMagang;
use App\Http\Controllers\Controller;
use App\Http\Requests\TimRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Satu perusahaan bisa punya banyak pembimbing. */
class TimController extends Controller
{
    public function index(Request $request): View
    {
        abort_if($request->user()->perusahaan === null, 403);

        return view('pembimbing.tim', [
            'perusahaan' => $request->user()->perusahaan,
            'tim' => $request->user()->perusahaan->pembimbing()
                ->withCount(['bimbingan' => fn ($q) => $q->where('status', StatusMagang::Aktif)])
                ->orderBy('name')->get(),
        ]);
    }

    /** Pemilik perusahaan membuatkan akun untuk pembimbing lain. */
    public function store(TimRequest $request): RedirectResponse
    {
        abort_unless($request->user()->isPemilikPerusahaan(), 403);

        User::create([
            ...$request->validated(),
            'role' => Role::Pembimbing,
            'perusahaan_id' => $request->user()->perusahaan_id,
        ]);

        return back()->with('sukses', 'Pembimbing ditambahkan.');
    }
}
