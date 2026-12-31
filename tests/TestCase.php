<?php

namespace Tests;

use App\Enums\Role;
use App\Enums\StatusMagang;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\Magang;
use App\Models\Perusahaan;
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

    protected function buatPerusahaan(array $data = []): Perusahaan
    {
        $pemilik = $this->buatUser(Role::Pembimbing);

        $perusahaan = Perusahaan::create([
            'pemilik_id' => $pemilik->id,
            'nama' => 'PT Contoh',
            'slug' => Str::lower(Str::random(8)),
            'bidang' => 'Teknologi',
            'kota' => 'Bandung',
            'alamat' => 'Jalan Contoh',
            'deskripsi' => 'Perusahaan contoh untuk pengujian.',
            'status' => 'disetujui',
            'latitude' => -6.9147,
            'longitude' => 107.6098,
            'hari_kerja' => [1, 2, 3, 4, 5],
            'hari_wfh' => [5],
            ...$data,
        ])->fresh();

        $pemilik->update(['perusahaan_id' => $perusahaan->id]);

        return $perusahaan;
    }

    protected function buatLowongan(?Perusahaan $perusahaan = null, array $data = []): Lowongan
    {
        $perusahaan ??= $this->buatPerusahaan();

        return Lowongan::create([
            'perusahaan_id' => $perusahaan->id,
            'dibuat_oleh' => $perusahaan->pemilik_id,
            'judul' => 'Web Developer',
            'slug' => Str::lower(Str::random(8)),
            'bidang' => 'Teknologi',
            'kota' => 'Bandung',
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
    protected function buatMagang(?Perusahaan $perusahaan = null): Magang
    {
        $lowongan = $this->buatLowongan($perusahaan);
        $peserta = $this->buatPeserta();
        $lamaran = $this->kirimLamaran($peserta, $lowongan);

        return Magang::create([
            'lamaran_id' => $lamaran->id,
            'lowongan_id' => $lowongan->id,
            'perusahaan_id' => $lowongan->perusahaan_id,
            'peserta_id' => $peserta->id,
            'pembimbing_id' => $lowongan->dibuat_oleh,
            'tanggal_mulai' => today()->subWeek(),
            'tanggal_selesai' => today()->addMonths(2),
            'status' => StatusMagang::Aktif,
        ])->fresh();
    }
}
