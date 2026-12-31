<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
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
        // Yang mendaftar sendiri selalu peserta. Pembimbing dibuatkan admin.
        $user = User::create([...$request->validated(), 'role' => Role::Peserta]);
        $user->profil()->create();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('peserta.pendaftaran.create')
            ->with('sukses', 'Akun jadi. Sekarang isi formulir pendaftarannya.');
    }
}
