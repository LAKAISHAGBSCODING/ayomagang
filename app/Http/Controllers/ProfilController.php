<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfilRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profil', ['user' => $request->user()->load('profil')]);
    }

    public function update(ProfilRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->update($request->safe()->only(['name', 'email', 'no_hp']));

        if ($user->isPeserta()) {
            $profil = $user->profil()->updateOrCreate([], $request->safe()->only(['kampus', 'jurusan', 'nim']));

            if ($request->hasFile('cv')) {
                $profil->gantiCv($request->file('cv'));
            }
        }

        return back()->with('sukses', 'Profil tersimpan.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('sukses', 'Password diganti.');
    }
}
