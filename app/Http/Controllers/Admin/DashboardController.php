<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Enums\StatusMagang;
use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\Magang;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Services\PembaruanService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(PembaruanService $pembaruanService): View
    {
        return view('admin.dashboard', [
            'jumlah' => [
                'Magang aktif' => Magang::where('status', StatusMagang::Aktif)->count(),
                'Pendaftaran diproses' => Pendaftaran::whereIn('status', StatusPendaftaran::yangBerjalan())->count(),
                'Pembimbing' => User::pembimbingAktif()->count(),
                'Peserta terdaftar' => User::where('role', Role::Peserta)->count(),
            ],
            'adaPembaruan' => $pembaruanService->migrasiTertunda() !== [],
            'tim' => User::pembimbingAktif()
                ->withCount(['bimbingan' => fn ($q) => $q->where('status', StatusMagang::Aktif)])
                ->get(),
        ]);
    }
}
