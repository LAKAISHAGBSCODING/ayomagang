<?php

namespace Tests;

use App\Enums\Role;
use App\Enums\StatusMagang;
use App\Models\Instansi;
use App\Models\Magang;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('local');

        // Semua tes berjalan seolah-olah hari Senin jam 07.50.
        $this->travelTo('2027-02-01 07:50:00');

        Instansi::utama()->update(['latitude' => -6.9147, 'longitude' => 107.6098, 'hari_wfh' => [5]]);
    }

    /** Berganti akun di tengah tes: sidik password akun sebelumnya dilupakan dulu. */
    public function actingAs(Authenticatable $user, $guard = null)
    {
        $this->app['session']->forget('password_hash_web');

        return parent::actingAs($user, $guard);
    }

    protected function buatUser(Role $role, array $data = []): User
    {
        return User::create([
            'name' => 'Orang '.Str::random(5),
            'email' => Str::lower(Str::random(10)).'@example.com',
            'password' => 'password',
            'role' => $role,
            ...$data,
        ])->fresh();
    }

    protected function buatPeserta(): User
    {
        $user = $this->buatUser(Role::Peserta);
        Storage::put("cv/{$user->id}.pdf", '%PDF-1.4');
        $user->profil()->create(['cv_path' => "cv/{$user->id}.pdf"]);

        return $user;
    }

    protected function isiPendaftaran(array $data = []): array
    {
        return [
            'kampus' => 'Universitas Contoh',
            'no_hp' => '081234567890',
            'motivasi' => str_repeat('Saya ingin belajar di sini. ', 4),
            'tanggal_mulai' => today()->addDays(7)->toDateString(),
            'tanggal_selesai' => today()->addMonths(3)->toDateString(),
            ...$data,
        ];
    }

    protected function kirimPendaftaran(User $peserta, array $data = []): Pendaftaran
    {
        $this->actingAs($peserta)
            ->post(route('peserta.pendaftaran.store'), $this->isiPendaftaran($data))
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        return Pendaftaran::latest('id')->firstOrFail();
    }

    /** Magang aktif yang mulai Senin lalu. */
    protected function buatMagang(): Magang
    {
        $peserta = $this->buatPeserta();
        $pendaftaran = $this->kirimPendaftaran($peserta);

        return Magang::create([
            'pendaftaran_id' => $pendaftaran->id,
            'peserta_id' => $peserta->id,
            'pembimbing_id' => $this->buatUser(Role::Pembimbing)->id,
            'tanggal_mulai' => today()->subWeek(),
            'tanggal_selesai' => today()->addMonths(2),
            'status' => StatusMagang::Aktif,
        ])->fresh();
    }
}
