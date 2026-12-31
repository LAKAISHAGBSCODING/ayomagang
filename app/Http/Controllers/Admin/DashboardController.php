<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Enums\StatusLamaran;
use App\Enums\StatusMagang;
use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\Magang;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'jumlah' => [
                'Magang aktif' => Magang::where('status', StatusMagang::Aktif)->count(),
                'Lamaran diproses' => Lamaran::whereIn('status', StatusLamaran::yangBerjalan())->count(),
                'Lowongan dibuka' => Lowongan::terbuka()->count(),
                'Peserta terdaftar' => User::where('role', Role::Peserta)->count(),
            ],
            'tim' => User::pembimbingAktif()
                ->withCount(['bimbingan' => fn ($q) => $q->where('status', StatusMagang::Aktif)])
                ->get(),
        ]);
    }
}
