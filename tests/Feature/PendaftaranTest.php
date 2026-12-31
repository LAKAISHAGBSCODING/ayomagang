<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Enums\StatusPendaftaran;
use App\Models\Magang;
use App\Models\Pendaftaran;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PendaftaranTest extends TestCase
{
    public function test_pendaftaran_kelompok_diterima_hanya_untuk_yang_setuju(): void
    {
        [$ketua, $setuju, $diam] = [$this->buatPeserta(), $this->buatPeserta(), $this->buatPeserta()];
        $pembimbing = $this->buatUser(Role::Pembimbing);

        $pendaftaran = $this->kirimPendaftaran($ketua, ['anggota' => [$setuju->email, $diam->email, '']]);
        $this->assertSame(3, $pendaftaran->anggota()->count());

        // CV teman yang belum setuju tidak boleh dilihat pembimbing.
        $this->actingAs($pembimbing)->get(route('berkas.cv', $setuju))->assertForbidden();
        $this->actingAs($setuju)->put(route('peserta.pendaftaran.konfirmasi', $pendaftaran), ['konfirmasi' => 'setuju'])->assertSessionHasNoErrors();
        $this->actingAs($pembimbing)->get(route('berkas.cv', $setuju))->assertOk();

        $this->actingAs($pembimbing)->put(route('pembimbing.pendaftaran.update', $pendaftaran), ['status' => 'diterima', 'pembimbing_id' => $pembimbing->id])
            ->assertSessionHasNoErrors();

        $this->assertSame(StatusPendaftaran::Diterima, $pendaftaran->fresh()->status);
        $this->assertEqualsCanonicalizing([$ketua->id, $setuju->id], Magang::pluck('peserta_id')->all());
    }

    public function test_status_tidak_bisa_mundur_dan_menolak_wajib_ada_alasan(): void
    {
        $pembimbing = $this->buatUser(Role::Pembimbing);
        $pendaftaran = $this->kirimPendaftaran($this->buatPeserta());
        $url = route('pembimbing.pendaftaran.update', $pendaftaran);

        $this->actingAs($pembimbing)->put($url, ['status' => 'wawancara', 'wawancara_pada' => '2027-02-03T10:00', 'wawancara_tempat' => 'Kantor'])->assertSessionHasNoErrors();
        $this->actingAs($pembimbing)->put($url, ['status' => 'ditinjau'])->assertSessionHasErrors('status');
        $this->actingAs($pembimbing)->put($url, ['status' => 'ditolak'])->assertSessionHasErrors('catatan');
        $this->actingAs($pembimbing)->put($url, ['status' => 'ditolak', 'catatan' => 'Kuota sudah penuh.'])->assertSessionHasNoErrors();

        $this->assertSame('Kuota sudah penuh.', $pendaftaran->fresh()->alasan_tolak);
        $this->assertSame(3, $pendaftaran->riwayat()->count());
    }

    public function test_peserta_lain_tidak_bisa_melihat_pendaftaran(): void
    {
        $peserta = $this->buatPeserta();
        $pendaftaran = $this->kirimPendaftaran($peserta);
        $orangLain = $this->buatPeserta();

        $this->actingAs($orangLain)->get(route('pembimbing.pendaftaran.show', $pendaftaran))->assertForbidden();
        $this->actingAs($orangLain)->put(route('pembimbing.pendaftaran.update', $pendaftaran), ['status' => 'ditinjau'])->assertForbidden();
        $this->actingAs($orangLain)->get(route('berkas.cv', $peserta))->assertForbidden();
        $this->actingAs($this->buatPeserta())->get(route('peserta.pendaftaran.show', $pendaftaran))->assertForbidden();
    }

    public function test_hanya_pembimbing_yang_bisa_ditugaskan(): void
    {
        $pendaftaran = $this->kirimPendaftaran($this->buatPeserta());

        $this->actingAs($this->buatUser(Role::Pembimbing))
            ->put(route('pembimbing.pendaftaran.update', $pendaftaran), ['status' => 'diterima', 'pembimbing_id' => $this->buatPeserta()->id])
            ->assertSessionHasErrors('pembimbing_id');
    }

    public function test_tidak_bisa_mendaftar_dua_kali_dan_cv_wajib(): void
    {
        $peserta = $this->buatPeserta();
        $pendaftaran = $this->kirimPendaftaran($peserta);

        $this->actingAs($peserta)->post(route('peserta.pendaftaran.store'), $this->isiPendaftaran())->assertSessionHasErrors('motivasi');
        $this->assertSame(1, Pendaftaran::count());

        $this->actingAs($peserta)->delete(route('peserta.pendaftaran.destroy', $pendaftaran));
        $this->assertSame(StatusPendaftaran::Dibatalkan, $pendaftaran->fresh()->status);

        $peserta->profil->update(['cv_path' => null]);
        $this->actingAs($peserta->fresh())->post(route('peserta.pendaftaran.store'), $this->isiPendaftaran())->assertSessionHasErrors('cv');
        $this->post(route('peserta.pendaftaran.store'), $this->isiPendaftaran(['cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf')]))->assertSessionHasNoErrors();
        $this->assertTrue($peserta->fresh()->punyaCv());
    }
}
