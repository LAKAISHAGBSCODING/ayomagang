<?php

namespace Tests\Feature;

use App\Enums\StatusLamaran;
use App\Models\Lamaran;
use App\Models\Magang;
use Tests\TestCase;

class LamaranTest extends TestCase
{
    public function test_lamaran_kelompok_diterima_hanya_untuk_yang_setuju(): void
    {
        $lowongan = $this->buatLowongan();
        [$ketua, $setuju, $diam] = [$this->buatPeserta(), $this->buatPeserta(), $this->buatPeserta()];
        $pembimbing = $lowongan->perusahaan->pemilik->fresh();

        $lamaran = $this->kirimLamaran($ketua, $lowongan, ['anggota' => [$setuju->email, $diam->email, '']]);
        $this->assertSame(3, $lamaran->anggota()->count());

        // CV teman yang belum setuju tidak boleh dilihat perusahaan.
        $this->actingAs($pembimbing)->get(route('berkas.cv', $setuju))->assertForbidden();
        $this->actingAs($setuju)->put(route('peserta.lamaran.konfirmasi', $lamaran), ['konfirmasi' => 'setuju'])->assertSessionHasNoErrors();
        $this->actingAs($pembimbing)->get(route('berkas.cv', $setuju))->assertOk();

        $this->actingAs($pembimbing)->put(route('pembimbing.lamaran.update', $lamaran), ['status' => 'diterima', 'pembimbing_id' => $pembimbing->id])
            ->assertSessionHasNoErrors();

        $this->assertSame(StatusLamaran::Diterima, $lamaran->fresh()->status);
        $this->assertEqualsCanonicalizing([$ketua->id, $setuju->id], Magang::pluck('peserta_id')->all());
        $this->assertSame(0, $lowongan->sisaKuota());
    }

    public function test_tidak_bisa_menerima_melebihi_kuota(): void
    {
        $lowongan = $this->buatLowongan(null, ['kuota' => 1]);
        $pembimbing = $lowongan->perusahaan->pemilik->fresh();
        $satu = $this->kirimLamaran($this->buatPeserta(), $lowongan);
        $dua = $this->kirimLamaran($this->buatPeserta(), $lowongan);
        $terima = ['status' => 'diterima', 'pembimbing_id' => $pembimbing->id];

        $this->actingAs($pembimbing)->put(route('pembimbing.lamaran.update', $satu), $terima)->assertSessionHasNoErrors();
        $this->actingAs($pembimbing)->put(route('pembimbing.lamaran.update', $dua), $terima)->assertSessionHasErrors('status');

        $this->assertSame(StatusLamaran::Dikirim, $dua->fresh()->status);
        $this->assertSame(1, Magang::count());
    }

    public function test_status_tidak_bisa_mundur_dan_menolak_wajib_ada_alasan(): void
    {
        $lowongan = $this->buatLowongan();
        $pembimbing = $lowongan->perusahaan->pemilik->fresh();
        $lamaran = $this->kirimLamaran($this->buatPeserta(), $lowongan);
        $url = route('pembimbing.lamaran.update', $lamaran);

        $this->actingAs($pembimbing)->put($url, ['status' => 'wawancara', 'wawancara_pada' => '2027-02-03T10:00', 'wawancara_tempat' => 'Kantor'])->assertSessionHasNoErrors();
        $this->actingAs($pembimbing)->put($url, ['status' => 'ditinjau'])->assertSessionHasErrors('status');
        $this->actingAs($pembimbing)->put($url, ['status' => 'ditolak'])->assertSessionHasErrors('catatan');
        $this->actingAs($pembimbing)->put($url, ['status' => 'ditolak', 'catatan' => 'Kuota sudah penuh.'])->assertSessionHasNoErrors();

        $this->assertSame('Kuota sudah penuh.', $lamaran->fresh()->alasan_tolak);
        $this->assertSame(3, $lamaran->riwayat()->count());
    }

    public function test_perusahaan_lain_tidak_bisa_melihat_pelamar(): void
    {
        $peserta = $this->buatPeserta();
        $lamaran = $this->kirimLamaran($peserta, $this->buatLowongan());
        $orangLain = $this->buatPerusahaan()->pemilik->fresh();

        $this->actingAs($orangLain)->get(route('pembimbing.lamaran.show', $lamaran))->assertForbidden();
        $this->actingAs($orangLain)->put(route('pembimbing.lamaran.update', $lamaran), ['status' => 'ditinjau'])->assertForbidden();
        $this->actingAs($orangLain)->get(route('berkas.cv', $peserta))->assertForbidden();
        $this->actingAs($this->buatPeserta())->get(route('peserta.lamaran.show', $lamaran))->assertForbidden();
    }

    public function test_pembimbing_dari_perusahaan_lain_tidak_bisa_ditugaskan(): void
    {
        $lowongan = $this->buatLowongan();
        $lamaran = $this->kirimLamaran($this->buatPeserta(), $lowongan);

        $this->actingAs($lowongan->perusahaan->pemilik->fresh())
            ->put(route('pembimbing.lamaran.update', $lamaran), ['status' => 'diterima', 'pembimbing_id' => $this->buatPerusahaan()->pemilik_id])
            ->assertSessionHasErrors('pembimbing_id');
    }

    public function test_tidak_bisa_melamar_dua_kali_atau_tanpa_cv(): void
    {
        $lowongan = $this->buatLowongan();
        $peserta = $this->buatPeserta();
        $lamaran = $this->kirimLamaran($peserta, $lowongan);

        $this->actingAs($peserta)->post(route('peserta.lamaran.store', $lowongan), $this->isiLamaran())->assertSessionHasErrors('motivasi');
        $this->assertSame(1, Lamaran::count());

        $this->actingAs($peserta)->delete(route('peserta.lamaran.destroy', $lamaran));
        $this->assertSame(StatusLamaran::Dibatalkan, $lamaran->fresh()->status);

        $peserta->profil->update(['cv_path' => null]);
        $this->actingAs($peserta->fresh())->get(route('peserta.lamaran.create', $lowongan))->assertRedirect(route('profil.edit'));
    }
}
