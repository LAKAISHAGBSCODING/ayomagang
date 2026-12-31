<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfilRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
            $data = $request->safe()->only(['kampus', 'jurusan', 'nim', 'tentang']);

            if ($request->hasFile('cv')) {
                $cvLama = $user->profil?->cv_path;
                $data['cv_path'] = $request->file('cv')->store('cv');
            }

            $user->profil()->updateOrCreate([], $data);

            // CV lama baru dihapus setelah yang baru tersimpan.
            if (isset($cvLama)) {
                Storage::delete($cvLama);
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
