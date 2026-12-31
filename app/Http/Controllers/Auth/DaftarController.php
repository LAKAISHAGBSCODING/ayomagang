<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\DaftarRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DaftarController extends Controller
{
    public function create(): View
    {
        return view('auth.daftar');
    }

    public function store(DaftarRequest $request): RedirectResponse
    {
        $user = User::create($request->validated());

        if ($user->isPeserta()) {
            $user->profil()->create();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $user->isPeserta()
            ? redirect()->route('profil.edit')->with('sukses', 'Akun jadi. Lengkapi profil dan CV supaya bisa melamar.')
            : redirect()->route('pembimbing.perusahaan.edit')->with('sukses', 'Akun jadi. Sekarang isi data perusahaan.');
    }
}
