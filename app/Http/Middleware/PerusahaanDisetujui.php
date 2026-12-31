<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Fitur rekrutmen baru terbuka setelah perusahaan diverifikasi admin. */
class PerusahaanDisetujui
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()->perusahaan?->isDisetujui()) {
            return redirect()->route('pembimbing.perusahaan.edit')
                ->with('info', 'Fitur ini terbuka setelah perusahaan diverifikasi admin.');
        }

        return $next($request);
    }
}
