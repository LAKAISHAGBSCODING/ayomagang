<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Enums\StatusMagang;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

/** Daftar pembimbing. Akunnya ditambah dan diubah lewat menu Pengguna. */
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
}
