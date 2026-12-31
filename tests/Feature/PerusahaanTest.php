<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Enums\StatusPerusahaan;
use App\Models\Perusahaan;
use App\Models\User;
use Tests\TestCase;

class PerusahaanTest extends TestCase
{
    public function test_perusahaan_baru_harus_diverifikasi_dulu(): void
    {
        $pemilik = $this->buatUser(Role::Pembimbing);
        $data = ['nama' => 'PT Baru', 'bidang' => 'Teknologi', 'kota' => 'Bogor', 'alamat' => 'Jalan A', 'deskripsi' => str_repeat('Perusahaan baru. ', 5)];

        $this->actingAs($pemilik)->put(route('pembimbing.perusahaan.update'), $data)->assertSessionHasNoErrors();
        $perusahaan = Perusahaan::sole();
        $this->assertSame(StatusPerusahaan::Menunggu, $perusahaan->status);
        $this->actingAs($pemilik->fresh())->get(route('pembimbing.lowongan.create'))->assertRedirect(route('pembimbing.perusahaan.edit'));

        $this->actingAs($this->buatUser(Role::Admin))->put(route('admin.perusahaan.update', $perusahaan), ['status' => 'disetujui']);
        $this->actingAs($pemilik->fresh())->get(route('pembimbing.lowongan.create'))->assertOk();
    }

    public function test_hanya_pemilik_yang_bisa_menambah_pembimbing(): void
    {
        $perusahaan = $this->buatPerusahaan();
        $data = ['name' => 'Pembimbing Dua', 'email' => 'dua@example.com', 'password' => 'rahasia123'];

        $this->actingAs($perusahaan->pemilik->fresh())->post(route('pembimbing.tim.store'), $data)->assertSessionHasNoErrors();
        $dua = User::where('email', 'dua@example.com')->sole();
        $this->assertSame($perusahaan->id, $dua->perusahaan_id);

        $this->actingAs($dua)->post(route('pembimbing.tim.store'), [...$data, 'email' => 'tiga@example.com'])->assertForbidden();
        $this->actingAs($dua)->get(route('pembimbing.aturan-absen.edit'))->assertForbidden();
    }

    public function test_aturan_absen_tersimpan(): void
    {
        $perusahaan = $this->buatPerusahaan();

        $this->actingAs($perusahaan->pemilik->fresh())->put(route('pembimbing.aturan-absen.update'), [
            'latitude' => '-6.2', 'longitude' => '106.8', 'radius_meter' => 500, 'jam_masuk' => '09:00', 'jam_pulang' => '17:00',
            'toleransi_menit' => 10, 'hari_kerja' => ['1', '2'], 'hari_wfh' => ['2'],
        ])->assertSessionHasNoErrors();

        $this->assertSame([1, 2], $perusahaan->fresh()->hari_kerja);
        $this->assertSame([2], $perusahaan->fresh()->hari_wfh);
    }

    public function test_lowongan_perusahaan_lain_tidak_bisa_diubah(): void
    {
        $lowongan = $this->buatLowongan();
        $orangLain = $this->buatPerusahaan()->pemilik->fresh();

        $this->actingAs($orangLain)->get(route('pembimbing.lowongan.edit', $lowongan))->assertForbidden();
        $this->actingAs($orangLain)->delete(route('pembimbing.lowongan.destroy', $lowongan))->assertForbidden();
    }

    public function test_saringan_lowongan(): void
    {
        $this->buatLowongan(null, ['judul' => 'Posisi Dibayar', 'uang_saku' => 500000]);
        $this->buatLowongan(null, ['judul' => 'Posisi Gratis']);
        $this->buatLowongan(null, ['judul' => 'Masih Draf', 'status' => 'draf']);
        $this->buatLowongan(null, ['judul' => 'Sudah Lewat', 'batas_lamar' => today()->subDay()]);

        $this->get('/lowongan')->assertSee('Posisi Dibayar')->assertSee('Posisi Gratis')->assertDontSee('Masih Draf')->assertDontSee('Sudah Lewat');
        $this->get('/lowongan?dibayar=1')->assertSee('Posisi Dibayar')->assertDontSee('Posisi Gratis');
        $this->get('/lowongan?cari=gratis')->assertDontSee('Posisi Dibayar')->assertSee('Posisi Gratis');
    }
}
