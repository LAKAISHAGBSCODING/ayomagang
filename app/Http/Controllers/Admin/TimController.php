<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Enums\StatusMagang;
use App\Http\Controllers\Controller;
use App\Http\Requests\TimRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Pembimbing bisa lebih dari satu, akunnya dibuatkan admin. */
class TimController extends Controller
{
    public function index(): View
    {
        return view('admin.tim', [
            'tim' => User::where('role', Role::Pembimbing)
                ->withCount(['bimbingan' => fn ($q) => $q->where('status', StatusMagang::Aktif)])
                ->orderBy('name')->get(),
        ]);
    }

    public function store(TimRequest $request): RedirectResponse
    {
        User::create([...$request->validated(), 'role' => Role::Pembimbing]);

        return back()->with('sukses', 'Pembimbing ditambahkan.');
    }
}
