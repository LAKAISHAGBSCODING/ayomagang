<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\LogbookRequest;
use App\Models\Logbook;
use App\Models\Magang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LogbookController extends Controller
{
    public function index(Request $request): View
    {
        $magang = $request->user()->magangAktif();

        return view('peserta.logbook.index', [
            'magang' => $magang,
            'logbook' => $magang?->logbook()->withCount('komentar')->latest('tanggal')->latest('id')->paginate(15),
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->magangAktif() !== null, 403);

        return view('peserta.logbook.form', ['logbook' => new Logbook(['tanggal' => today()])]);
    }

    public function store(LogbookRequest $request): RedirectResponse
    {
        $magang = $request->user()->magangAktif() ?? abort(403);
        $this->pastikanDalamPeriode($magang, $request);

        $logbook = $magang->logbook()->create([
            ...$request->safe()->except('foto'),
            'foto_path' => $request->file('foto')?->store("logbook/{$magang->id}"),
        ]);

        return redirect()->route('peserta.logbook.show', $logbook)->with('sukses', 'Logbook tersimpan.');
    }

    public function show(Logbook $logbook): View
    {
        Gate::authorize('ikuti', $logbook->magang);

        return view('peserta.logbook.show', ['logbook' => $logbook->load('komentar.user')]);
    }

    public function edit(Logbook $logbook): View
    {
        $this->pastikanBisaDiubah($logbook);

        return view('peserta.logbook.form', ['logbook' => $logbook]);
    }

    public function update(LogbookRequest $request, Logbook $logbook): RedirectResponse
    {
        $this->pastikanBisaDiubah($logbook);
        $this->pastikanDalamPeriode($logbook->magang, $request);

        $data = $request->safe()->except('foto');

        if ($request->hasFile('foto')) {
            $fotoLama = $logbook->foto_path;
            $data['foto_path'] = $request->file('foto')->store("logbook/{$logbook->magang_id}");
        }

        $logbook->update($data);

        if (isset($fotoLama)) {
            Storage::delete($fotoLama);
        }

        return redirect()->route('peserta.logbook.show', $logbook)->with('sukses', 'Logbook diperbarui.');
    }

    public function destroy(Logbook $logbook): RedirectResponse
    {
        $this->pastikanBisaDiubah($logbook);

        $foto = $logbook->foto_path;
        $logbook->delete();

        if ($foto !== null) {
            Storage::delete($foto);
        }

        return redirect()->route('peserta.logbook.index')->with('sukses', 'Logbook dihapus.');
    }

    /** Logbook hanya bisa diubah pemiliknya, selama magang masih aktif. */
    private function pastikanBisaDiubah(Logbook $logbook): void
    {
        Gate::authorize('ikuti', $logbook->magang);
        abort_unless($logbook->magang->isAktif(), 403);
    }

    private function pastikanDalamPeriode(Magang $magang, LogbookRequest $request): void
    {
        if (! $request->date('tanggal')->betweenIncluded($magang->tanggal_mulai, $magang->tanggal_selesai)) {
            throw ValidationException::withMessages(['tanggal' => 'Tanggal harus di dalam periode magang.']);
        }
    }
}
