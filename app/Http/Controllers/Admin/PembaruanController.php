<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PembaruanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;

/** Menjalankan migration dari web, untuk hosting yang tidak punya terminal. */
class PembaruanController extends Controller
{
    public function __invoke(PembaruanService $pembaruanService): RedirectResponse
    {
        if ($pembaruanService->migrasiTertunda() !== []) {
            Artisan::call('migrate', ['--force' => true]);
        }

        return back()->with('sukses', 'Database sudah versi terbaru.');
    }
}
