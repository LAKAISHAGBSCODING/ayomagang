<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\DaftarController;
use App\Http\Controllers\Auth\MasukController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Pembimbing;
use App\Http\Controllers\Peserta;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Publik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Publik: bisa dibuka tanpa login
|--------------------------------------------------------------------------
*/
Route::get('/', Publik\BerandaController::class)->name('beranda');
Route::get('/lowongan', [Publik\LowonganController::class, 'index'])->name('lowongan.index');
Route::get('/lowongan/{lowongan:slug}', [Publik\LowonganController::class, 'show'])->name('lowongan.show');
Route::get('/tentang', Publik\TentangController::class)->name('tentang');

/*
|--------------------------------------------------------------------------
| Tamu: hanya untuk yang belum login
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [MasukController::class, 'create'])->name('masuk');
    Route::post('/masuk', [MasukController::class, 'store'])->middleware('throttle:masuk');
    Route::get('/daftar', [DaftarController::class, 'create'])->name('daftar');
    Route::post('/daftar', [DaftarController::class, 'store'])->middleware('throttle:10,1');
});

Route::post('/keluar', [MasukController::class, 'destroy'])->middleware('auth')->name('keluar');

/*
|--------------------------------------------------------------------------
| Semua role yang sudah login
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'aktif'])->group(function () {
    // Arahkan ke dashboard sesuai role: admin, pembimbing, atau peserta.
    Route::get('/dashboard', fn (Request $request) => redirect()->route($request->user()->role->value.'.dashboard'))
        ->name('dashboard');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

    Route::get('/magang/{magang}/laporan', [LaporanController::class, 'show'])->name('laporan.show');

    Route::prefix('berkas')->name('berkas.')->group(function () {
        Route::get('/cv/{peserta}', [BerkasController::class, 'cv'])->name('cv');
        Route::get('/surat/{lamaran}', [BerkasController::class, 'surat'])->name('surat');
        Route::get('/absensi/{absensi}', [BerkasController::class, 'absensi'])->name('absensi');
        Route::get('/logbook/{logbook}', [BerkasController::class, 'logbook'])->name('logbook');
    });
});

/*
|--------------------------------------------------------------------------
| Peserta
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'aktif', 'role:peserta'])->prefix('peserta')->name('peserta.')->group(function () {
    Route::get('/', Peserta\DashboardController::class)->name('dashboard');

    Route::get('/lamaran', [Peserta\LamaranController::class, 'index'])->name('lamaran.index');
    Route::get('/lowongan/{lowongan:slug}/lamar', [Peserta\LamaranController::class, 'create'])->name('lamaran.create');
    Route::post('/lowongan/{lowongan:slug}/lamar', [Peserta\LamaranController::class, 'store'])->name('lamaran.store');
    Route::get('/lamaran/{lamaran}', [Peserta\LamaranController::class, 'show'])->name('lamaran.show');
    Route::delete('/lamaran/{lamaran}', [Peserta\LamaranController::class, 'destroy'])->name('lamaran.destroy');
    Route::put('/lamaran/{lamaran}/konfirmasi', [Peserta\KonfirmasiAnggotaController::class, 'update'])->name('lamaran.konfirmasi');

    Route::get('/magang', [Peserta\MagangController::class, 'index'])->name('magang.index');
    Route::post('/magang/{magang}/ulasan', [Peserta\UlasanController::class, 'store'])->name('ulasan.store');

    Route::get('/absensi', [Peserta\AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi', [Peserta\AbsensiController::class, 'store'])->name('absensi.store');
    Route::put('/absensi/pulang', [Peserta\AbsensiController::class, 'update'])->name('absensi.pulang');

    Route::resource('logbook', Peserta\LogbookController::class);
});

/*
|--------------------------------------------------------------------------
| Pembimbing
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'aktif', 'role:pembimbing'])->prefix('pembimbing')->name('pembimbing.')->group(function () {
    Route::get('/', Pembimbing\DashboardController::class)->name('dashboard');

    Route::resource('lowongan', Pembimbing\LowonganController::class)->except('show');

    Route::get('/lamaran', [Pembimbing\LamaranController::class, 'index'])->name('lamaran.index');
    Route::get('/lamaran/{lamaran}', [Pembimbing\LamaranController::class, 'show'])->name('lamaran.show');
    Route::put('/lamaran/{lamaran}', [Pembimbing\LamaranController::class, 'update'])->name('lamaran.update');

    Route::get('/magang', [Pembimbing\MagangController::class, 'index'])->name('magang.index');
    Route::get('/magang/{magang}', [Pembimbing\MagangController::class, 'show'])->name('magang.show');
    Route::put('/magang/{magang}', [Pembimbing\MagangController::class, 'update'])->name('magang.update');
    Route::put('/magang/{magang}/penilaian', [Pembimbing\PenilaianController::class, 'update'])->name('penilaian.update');
    Route::post('/logbook/{logbook}/komentar', [Pembimbing\KomentarLogbookController::class, 'store'])->name('komentar.store');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'aktif', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    // Data instansi, aturan absen, dan tim pembimbing
    Route::get('/instansi', [Admin\InstansiController::class, 'edit'])->name('instansi.edit');
    Route::put('/instansi', [Admin\InstansiController::class, 'update'])->name('instansi.update');
    Route::get('/aturan-absen', [Admin\AturanAbsenController::class, 'edit'])->name('aturan-absen.edit');
    Route::put('/aturan-absen', [Admin\AturanAbsenController::class, 'update'])->name('aturan-absen.update');
    Route::get('/tim', [Admin\TimController::class, 'index'])->name('tim.index');
    Route::post('/tim', [Admin\TimController::class, 'store'])->name('tim.store');

    Route::get('/magang', [Admin\MagangController::class, 'index'])->name('magang.index');
    Route::put('/magang/{magang}', [Admin\MagangController::class, 'update'])->name('magang.update');

    Route::get('/pengguna', [Admin\PenggunaController::class, 'index'])->name('pengguna.index');
    Route::put('/pengguna/{pengguna}', [Admin\PenggunaController::class, 'update'])->name('pengguna.update');

    Route::get('/ulasan', [Admin\UlasanController::class, 'index'])->name('ulasan.index');
    Route::put('/ulasan/{ulasan}', [Admin\UlasanController::class, 'update'])->name('ulasan.update');
});
