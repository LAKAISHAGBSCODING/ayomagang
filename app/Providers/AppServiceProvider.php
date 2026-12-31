<?php

namespace App\Providers;

use App\Models\Instansi;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(Migrator::class, fn ($app) => $app->make('migrator'));
    }

    public function boot(): void
    {
        // Saat development, langsung error kalau ada query N+1 atau kolom yang salah ketik.
        Model::shouldBeStrict(! $this->app->isProduction());

        // Hosting sering menaruh https di depan PHP, jadi link dibuat https sesuai APP_URL.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceHttps();
        }

        // Maksimal 6 kali coba login per menit, dihitung per email dan alamat IP.
        RateLimiter::for('masuk', fn (Request $request) => Limit::perMinute(6)
            ->by(Str::lower($request->string('email')->toString()).'|'.$request->ip()));

        // Data instansi bisa dipakai di semua tampilan lewat variabel $instansi.
        View::composer('*', fn ($view) => $view->with('instansi', Instansi::utama()));

        Paginator::defaultView('components.paginasi');
    }
}
