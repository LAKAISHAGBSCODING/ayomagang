<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\PenggunaRequest;
use App\Models\Pendaftaran;
use App\Models\Penilaian;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $role = Role::tryFrom($request->string('role')->toString());
        $cari = $request->string('cari')->trim()->toString();

        return view('admin.pengguna.index', [
            'pengguna' => User::when($role, fn ($q) => $q->where('role', $role))
                ->when($cari, fn ($q) => $q->where(
                    fn ($q) => $q->where('name', 'like', "%{$cari}%")->orWhere('email', 'like', "%{$cari}%")
                ))
                ->latest('id')->paginate(20)->withQueryString(),
            'role' => $role,
            'cari' => $cari,
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.pengguna.form', [
            'pengguna' => new User([
                'role' => Role::tryFrom($request->string('role')->toString()) ?? Role::Peserta,
                'is_aktif' => true,
            ]),
        ]);
    }

    public function store(PenggunaRequest $request): RedirectResponse
    {
        $this->pastikanPunyaProfil(User::create($request->validated()));

        return redirect()->route('admin.pengguna.index')->with('sukses', 'Akun ditambahkan.');
    }

    public function edit(User $pengguna): View
    {
        return view('admin.pengguna.form', ['pengguna' => $pengguna]);
    }

    public function update(PenggunaRequest $request, User $pengguna): RedirectResponse
    {
        $data = $request->safe()->except('password');

        if ($request->filled('password')) {
            $data['password'] = $request->validated('password');
            // Token "tetap masuk" yang lama tidak berlaku lagi.
            $pengguna->setRememberToken(Str::random(60));
        }

        $pengguna->update($data);
        $this->pastikanPunyaProfil($pengguna);

        return redirect()->route('admin.pengguna.index')->with('sukses', 'Akun diperbarui.');
    }

    public function destroy(Request $request, User $pengguna): RedirectResponse
    {
        abort_if($pengguna->is($request->user()), 403);

        // Akun yang punya riwayat magang tidak dihapus, supaya absen dan nilainya tetap utuh.
        $punyaRiwayat = $pengguna->magang()->exists()
            || $pengguna->bimbingan()->exists()
            || Penilaian::where('dinilai_oleh', $pengguna->id)->exists();

        if ($punyaRiwayat) {
            return back()->with('gagal', 'Akun ini punya riwayat magang. Nonaktifkan saja.');
        }

        $berkas = Pendaftaran::where('ketua_id', $pengguna->id)->pluck('surat_pengantar_path')
            ->push($pengguna->profil?->cv_path)->filter()->values()->all();

        $pengguna->delete();
        Storage::delete($berkas);

        return redirect()->route('admin.pengguna.index')->with('sukses', 'Akun dihapus.');
    }

    private function pastikanPunyaProfil(User $pengguna): void
    {
        if ($pengguna->isPeserta()) {
            $pengguna->profil()->firstOrCreate();
        }
    }
}
