<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Logbook;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class KomentarLogbookController extends Controller
{
    public function store(Request $request, Logbook $logbook): RedirectResponse
    {
        Gate::authorize('bimbing', $logbook->magang);

        $data = $request->validate(['isi' => ['required', 'string', 'max:1000']]);

        $logbook->komentar()->create([...$data, 'user_id' => $request->user()->id]);

        return back()->with('sukses', 'Komentar terkirim.');
    }
}
