<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Enums\StatusMagang;
use App\Enums\StatusPerusahaan;
use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Models\Magang;
use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'jumlah' => [
                'Peserta' => User::where('role', Role::Peserta)->count(),
                'Perusahaan' => Perusahaan::where('status', StatusPerusahaan::Disetujui)->count(),
                'Lowongan dibuka' => Lowongan::terbuka()->count(),
                'Magang aktif' => Magang::where('status', StatusMagang::Aktif)->count(),
            ],
            'menunggu' => Perusahaan::where('status', StatusPerusahaan::Menunggu)
                ->with('pemilik')->oldest()->limit(10)->get(),
        ]);
    }
}
