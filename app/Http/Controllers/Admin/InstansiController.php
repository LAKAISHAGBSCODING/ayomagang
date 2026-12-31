<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\InstansiRequest;
use App\Models\Instansi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InstansiController extends Controller
{
    public function edit(): View
    {
        return view('admin.instansi', ['instansi' => Instansi::utama()]);
    }

    public function update(InstansiRequest $request): RedirectResponse
    {
        Instansi::utama()->update($request->validated());

        return back()->with('sukses', 'Data instansi tersimpan.');
    }
}
