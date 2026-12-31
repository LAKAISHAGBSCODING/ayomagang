<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Instansi;
use App\Models\User;
use Tests\TestCase;

class InstansiTest extends TestCase
{
    public function test_admin_mengubah_data_instansi(): void
    {
        $data = ['nama' => 'Instansi Baru', 'bidang' => 'Teknologi', 'kota' => 'Bogor', 'alamat' => 'Jalan A', 'deskripsi' => str_repeat('Tentang kami. ', 5)];

        $this->actingAs($this->buatUser(Role::Pembimbing))->put(route('admin.instansi.update'), $data)->assertForbidden();
        $this->actingAs($this->buatUser(Role::Admin))->put(route('admin.instansi.update'), $data)->assertSessionHasNoErrors();

        $this->assertSame('Instansi Baru', Instansi::sole()->nama);
    }

    public function test_admin_menambah_pembimbing_dan_memindahkan_bimbingan(): void
    {
        $admin = $this->buatUser(Role::Admin);
        $magang = $this->buatMagang();

        $this->actingAs($admin)->post(route('admin.tim.store'), ['name' => 'Pembimbing Dua', 'email' => 'dua@example.com', 'password' => 'rahasia123'])->assertSessionHasNoErrors();
        $dua = User::where('email', 'dua@example.com')->sole();
        $this->assertTrue($dua->isPembimbing());

        // Hanya akun pembimbing yang bisa ditugaskan.
        $this->put(route('admin.magang.update', $magang), ['pembimbing_id' => $magang->peserta_id])->assertSessionHasErrors('pembimbing_id');
        $this->put(route('admin.magang.update', $magang), ['pembimbing_id' => $dua->id])->assertSessionHasNoErrors();
        $this->assertSame($dua->id, $magang->fresh()->pembimbing_id);

        $this->actingAs($dua)->get(route('admin.tim.index'))->assertForbidden();
    }

    public function test_aturan_absen_tersimpan(): void
    {
        $this->actingAs($this->buatUser(Role::Admin))->put(route('admin.aturan-absen.update'), [
            'latitude' => '-6.2', 'longitude' => '106.8', 'radius_meter' => 500, 'jam_masuk' => '09:00', 'jam_pulang' => '17:00',
            'toleransi_menit' => 10, 'hari_kerja' => ['1', '2'], 'hari_wfh' => ['2'],
        ])->assertSessionHasNoErrors();

        $this->assertSame([1, 2], Instansi::sole()->hari_kerja);
        $this->assertSame([2], Instansi::sole()->hari_wfh);
    }

    public function test_peserta_tidak_bisa_mengelola_lowongan(): void
    {
        $lowongan = $this->buatLowongan();

        $this->actingAs($this->buatPeserta())->get(route('pembimbing.lowongan.edit', $lowongan))->assertForbidden();
        $this->delete(route('pembimbing.lowongan.destroy', $lowongan))->assertForbidden();
    }

    public function test_saringan_lowongan(): void
    {
        $this->buatLowongan(['judul' => 'Posisi Dibayar', 'uang_saku' => 500000]);
        $this->buatLowongan(['judul' => 'Posisi Gratis', 'bidang' => 'Desain']);
        $this->buatLowongan(['judul' => 'Masih Draf', 'status' => 'draf']);
        $this->buatLowongan(['judul' => 'Sudah Lewat', 'batas_lamar' => today()->subDay()]);

        $this->get('/lowongan')->assertSee('Posisi Dibayar')->assertSee('Posisi Gratis')->assertDontSee('Masih Draf')->assertDontSee('Sudah Lewat');
        $this->get('/lowongan?dibayar=1')->assertSee('Posisi Dibayar')->assertDontSee('Posisi Gratis');
        $this->get('/lowongan?bidang=Desain')->assertDontSee('Posisi Dibayar')->assertSee('Posisi Gratis');
        $this->get('/lowongan?cari=gratis')->assertDontSee('Posisi Dibayar')->assertSee('Posisi Gratis');
    }
}
