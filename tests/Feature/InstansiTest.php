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
        $data = ['nama' => 'Instansi Baru', 'bidang' => 'Teknologi', 'kota' => 'Bogor', 'alamat' => 'Jalan A', 'deskripsi' => str_repeat('Tentang kami. ', 5), 'is_pendaftaran_buka' => 1, 'maks_anggota' => 3];

        $this->actingAs($this->buatUser(Role::Pembimbing))->put(route('admin.instansi.update'), $data)->assertForbidden();
        $this->actingAs($this->buatUser(Role::Admin))->put(route('admin.instansi.update'), $data)->assertSessionHasNoErrors();

        $this->assertSame('Instansi Baru', Instansi::sole()->nama);
    }

    public function test_admin_menambah_pembimbing_dan_memindahkan_bimbingan(): void
    {
        $admin = $this->buatUser(Role::Admin);
        $magang = $this->buatMagang();

        $this->actingAs($admin)->post(route('admin.pengguna.store'), ['name' => 'Pembimbing Dua', 'email' => 'dua@example.com', 'password' => 'rahasia123', 'role' => 'pembimbing', 'is_aktif' => 1])->assertSessionHasNoErrors();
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

    public function test_pendaftaran_bisa_ditutup(): void
    {
        Instansi::utama()->update(['is_pendaftaran_buka' => false]);
        $peserta = $this->buatPeserta();

        $this->get('/')->assertSee('Pendaftaran sedang ditutup');
        $this->actingAs($peserta)->get(route('peserta.pendaftaran.create'))->assertSee('Pendaftaran sedang ditutup');
        $this->post(route('peserta.pendaftaran.store'), $this->isiPendaftaran())->assertForbidden();
    }
}
