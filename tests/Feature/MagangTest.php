<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Enums\StatusMagang;
use App\Models\Absensi;
use App\Services\AbsensiService;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class MagangTest extends TestCase
{
    private function isiAbsen(array $data = []): array
    {
        return ['tipe' => 'wfo', 'foto' => UploadedFile::fake()->image('absen.jpg'), 'latitude' => -6.9148, 'longitude' => 107.6099, ...$data];
    }

    public function test_absen_masuk_dan_pulang(): void
    {
        $magang = $this->buatMagang();
        $this->actingAs($magang->peserta)->post(route('peserta.absensi.store'), $this->isiAbsen())->assertSessionHasNoErrors();

        $absen = Absensi::sole();
        $this->assertFalse($absen->is_terlambat);
        $this->assertFalse($absen->is_luar_area);
        $this->assertLessThan(30, $absen->jarak_meter);

        // Absen kedua di hari yang sama ditolak.
        $this->post(route('peserta.absensi.store'), $this->isiAbsen())->assertSessionHasErrors('tipe');

        $this->travelTo('2027-02-01 16:05:00');
        $this->put(route('peserta.absensi.pulang'))->assertSessionHasNoErrors();
        $this->assertSame('16:05:00', $absen->fresh()->jam_pulang);
        $this->put(route('peserta.absensi.pulang'))->assertSessionHasErrors('tipe');
    }

    public function test_absen_terlambat_dan_di_luar_area_tetap_diterima(): void
    {
        $magang = $this->buatMagang();
        $this->travelTo('2027-02-01 08:30:00');

        $this->actingAs($magang->peserta)->post(route('peserta.absensi.store'), $this->isiAbsen(['latitude' => -6.2, 'longitude' => 106.8]))->assertSessionHasNoErrors();

        $this->assertTrue(Absensi::sole()->is_terlambat);
        $this->assertTrue(Absensi::sole()->is_luar_area);
    }

    public function test_wfh_hanya_di_hari_wfh_dan_libur_tidak_bisa_absen(): void
    {
        $magang = $this->buatMagang();
        $wfh = ['tipe' => 'wfh', 'foto' => UploadedFile::fake()->image('a.jpg'), 'keterangan' => 'Lanjut dari rumah'];

        $this->actingAs($magang->peserta)->post(route('peserta.absensi.store'), $wfh)->assertSessionHasErrors('tipe');
        $this->travelTo('2027-02-05 07:50:00'); // Jumat
        $this->post(route('peserta.absensi.store'), $wfh)->assertSessionHasNoErrors();
        $this->travelTo('2027-02-06 07:50:00'); // Sabtu
        $this->post(route('peserta.absensi.store'), $this->isiAbsen())->assertSessionHasErrors('tipe');
    }

    public function test_rekap_menghitung_alpa(): void
    {
        $magang = $this->buatMagang();
        $magang->absensi()->create(['tanggal' => '2027-01-25', 'tipe' => 'wfo', 'jam_masuk' => '08:00:00']);

        // Senin sampai Jumat minggu lalu = 5 hari kerja. Hari ini belum dihitung.
        $rekap = app(AbsensiService::class)->rekap($magang);

        $this->assertSame(5, $rekap['hari_kerja']);
        $this->assertSame(1, $rekap['hadir']);
        $this->assertSame(4, $rekap['alpa']);
        $this->assertSame(20, $rekap['persen']);
    }

    public function test_file_dan_logbook_tidak_bocor_ke_perusahaan_lain(): void
    {
        $magang = $this->buatMagang();
        $this->actingAs($magang->peserta)->post(route('peserta.absensi.store'), $this->isiAbsen());
        $orangLain = $this->buatPerusahaan()->pemilik->fresh();

        $this->get(route('berkas.absensi', Absensi::sole()))->assertOk();
        foreach ([$orangLain, $this->buatPeserta(), $this->buatUser(Role::Admin)] as $user) {
            $this->actingAs($user)->get(route('berkas.absensi', Absensi::sole()))->assertForbidden();
            $this->actingAs($user)->get(route('laporan.show', $magang))->assertForbidden();
        }
    }

    public function test_logbook_komentar_nilai_selesai_lalu_ulasan(): void
    {
        $magang = $this->buatMagang();
        $pembimbing = $magang->pembimbing;
        $peserta = $magang->peserta;

        $this->actingAs($peserta)->post(route('peserta.logbook.store'), ['tanggal' => '2026-12-01', 'judul' => 'Lama', 'kegiatan' => str_repeat('kerja ', 5)])->assertSessionHasErrors('tanggal');
        $this->post(route('peserta.logbook.store'), ['tanggal' => '2027-02-01', 'judul' => 'Hari ini', 'kegiatan' => str_repeat('kerja ', 5)])->assertSessionHasNoErrors();
        $this->post(route('peserta.ulasan.store', $magang), ['rating' => 5, 'isi' => str_repeat('bagus ', 5)])->assertForbidden();

        $logbook = $magang->logbook()->sole();
        $this->actingAs($pembimbing)->post(route('pembimbing.komentar.store', $logbook), ['isi' => 'Mantap'])->assertSessionHasNoErrors();

        // Belum dinilai, jadi belum bisa diselesaikan.
        $this->put(route('pembimbing.magang.update', $magang), ['status' => 'selesai'])->assertSessionHas('gagal');
        $this->put(route('pembimbing.penilaian.update', $magang), ['kedisiplinan' => 80, 'kerja_sama' => 90, 'komunikasi' => 85, 'inisiatif' => 75, 'kemampuan_teknis' => 90])->assertSessionHasNoErrors();
        $this->assertSame(84.0, $magang->penilaian()->sole()->nilai_akhir);

        // Nilai belum terlihat peserta sebelum magang diselesaikan.
        $this->actingAs($peserta)->get(route('laporan.show', $magang))->assertOk()->assertDontSee('Nilai akhir (');
        $this->actingAs($pembimbing)->put(route('pembimbing.magang.update', $magang), ['status' => 'selesai'])->assertSessionHas('sukses');
        $this->assertSame(StatusMagang::Selesai, $magang->fresh()->status);

        $this->actingAs($peserta)->get(route('laporan.show', $magang))->assertSee('Nilai akhir (');
        $this->put(route('peserta.logbook.update', $logbook), ['tanggal' => '2027-02-01', 'judul' => 'Ubah', 'kegiatan' => str_repeat('kerja ', 5)])->assertForbidden();
        $this->post(route('peserta.ulasan.store', $magang), ['rating' => 5, 'isi' => str_repeat('bagus ', 5), 'is_anonim' => 1])->assertSessionHasNoErrors();

        $this->get(route('perusahaan.show', $magang->perusahaan))->assertSee('Alumni magang')->assertDontSee($peserta->name.',');
    }

    public function test_pembimbing_lain_di_kantor_yang_sama_tidak_bisa_menilai(): void
    {
        $magang = $this->buatMagang();
        $rekan = $this->buatUser(Role::Pembimbing, ['perusahaan_id' => $magang->perusahaan_id]);
        $nilai = ['kedisiplinan' => 80, 'kerja_sama' => 80, 'komunikasi' => 80, 'inisiatif' => 80, 'kemampuan_teknis' => 80];

        $this->actingAs($rekan)->get(route('pembimbing.magang.show', $magang))->assertOk();
        $this->actingAs($rekan)->put(route('pembimbing.penilaian.update', $magang), $nilai)->assertForbidden();

        // Setelah pemilik memindahkan bimbingan, rekannya baru boleh menilai.
        $this->actingAs($magang->perusahaan->pemilik->fresh())->put(route('pembimbing.magang.pembimbing', $magang), ['pembimbing_id' => $rekan->id])->assertSessionHasNoErrors();
        $this->actingAs($rekan)->put(route('pembimbing.penilaian.update', $magang), $nilai)->assertSessionHasNoErrors();
    }
}
