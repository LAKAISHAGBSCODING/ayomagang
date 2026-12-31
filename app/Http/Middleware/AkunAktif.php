<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Keluarkan akun yang dinonaktifkan admin. */
class AkunAktif
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()->is_aktif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('masuk')->withErrors(['email' => 'Akun ini sedang dinonaktifkan.']);
        }

        return $next($request);
    }
}
