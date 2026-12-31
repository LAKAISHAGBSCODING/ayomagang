<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $role = Role::tryFrom($request->string('role')->toString());
        $cari = $request->string('cari')->trim()->toString();

        return view('admin.pengguna', [
            'pengguna' => User::when($role, fn ($q) => $q->where('role', $role))
                ->when($cari, fn ($q) => $q->where(
                    fn ($q) => $q->where('name', 'like', "%{$cari}%")->orWhere('email', 'like', "%{$cari}%")
                ))
                ->with('perusahaan')->latest()->paginate(20)->withQueryString(),
            'role' => $role,
            'cari' => $cari,
        ]);
    }

    /** Aktifkan atau nonaktifkan akun. */
    public function update(User $pengguna): RedirectResponse
    {
        abort_if($pengguna->isAdmin(), 403);

        $pengguna->update(['is_aktif' => ! $pengguna->is_aktif]);

        return back()->with('sukses', $pengguna->is_aktif ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.');
    }
}
