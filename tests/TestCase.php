<?php

namespace Tests;

use App\Enums\Role;
use App\Enums\StatusMagang;
use App\Models\Instansi;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\Magang;
use App\Models\User;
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

    protected function buatLowongan(array $data = []): Lowongan
    {
        return Lowongan::create([
            'dibuat_oleh' => $this->buatUser(Role::Pembimbing)->id,
            'judul' => 'Web Developer',
            'slug' => Str::lower(Str::random(8)),
            'bidang' => 'Teknologi',
            'sistem_kerja' => 'wfo',
            'uang_saku' => null,
            'durasi_bulan' => 3,
            'kuota' => 2,
            'maks_anggota' => 3,
            'deskripsi' => 'Mengerjakan web bersama tim.',
            'persyaratan' => 'Mau belajar.',
            'batas_lamar' => today()->addMonth(),
            'status' => 'buka',
            ...$data,
        ])->fresh();
    }

    protected function pembuat(Lowongan $lowongan): User
    {
        return User::findOrFail($lowongan->dibuat_oleh);
    }

    protected function isiLamaran(array $data = []): array
    {
        return [
            'motivasi' => str_repeat('Saya ingin belajar di sini. ', 4),
            'tanggal_mulai' => today()->addDays(7)->toDateString(),
            'tanggal_selesai' => today()->addMonths(3)->toDateString(),
            ...$data,
        ];
    }

    protected function kirimLamaran(User $peserta, Lowongan $lowongan, array $data = []): Lamaran
    {
        $this->actingAs($peserta)
            ->post(route('peserta.lamaran.store', $lowongan), $this->isiLamaran($data))
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        return Lamaran::latest('id')->firstOrFail();
    }

    /** Magang aktif yang mulai Senin lalu. */
    protected function buatMagang(): Magang
    {
        $lowongan = $this->buatLowongan();
        $peserta = $this->buatPeserta();
        $lamaran = $this->kirimLamaran($peserta, $lowongan);

        return Magang::create([
            'lamaran_id' => $lamaran->id,
            'lowongan_id' => $lowongan->id,
            'peserta_id' => $peserta->id,
            'pembimbing_id' => $lowongan->dibuat_oleh,
            'tanggal_mulai' => today()->subWeek(),
            'tanggal_selesai' => today()->addMonths(2),
            'status' => StatusMagang::Aktif,
        ])->fresh();
    }
}
