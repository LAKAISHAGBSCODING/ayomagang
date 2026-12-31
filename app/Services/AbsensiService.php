<?php

namespace App\Services;

use App\Enums\TipeAbsen;
use App\Models\Absensi;
use App\Models\Instansi;
use App\Models\Magang;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

/** Semua aturan absen dikumpulkan di sini supaya controller tetap pendek. */
class AbsensiService
{
    /**
     * Catat absen masuk hari ini.
     *
     * @param  array<string, mixed>  $data  data yang sudah lolos validasi
     */
    public function masuk(Magang $magang, array $data, ?UploadedFile $foto): Absensi
    {
        $instansi = Instansi::utama();
        $sekarang = now();
        $tipe = TipeAbsen::from($data['tipe']);

        $this->pastikanBolehAbsen($magang, $tipe);

        $absensi = new Absensi([
            'tanggal' => $sekarang->toDateString(),
            'tipe' => $tipe,
            'keterangan' => $data['keterangan'] ?? null,
            'foto_path' => $foto?->store("absensi/{$magang->id}"),
        ]);

        if ($tipe->isBekerja()) {
            $batasMasuk = today()->setTimeFromTimeString($instansi->jam_masuk)
                ->addMinutes($instansi->toleransi_menit);

            $absensi->jam_masuk = $sekarang->format('H:i:s');
            $absensi->is_terlambat = $sekarang->gt($batasMasuk);
        }

        if ($tipe === TipeAbsen::Wfo) {
            $absensi->latitude = $data['latitude'];
            $absensi->longitude = $data['longitude'];

            // Di luar area tetap diterima, tetapi diberi tanda untuk pembimbing.
            if ($instansi->latitude !== null && $instansi->longitude !== null) {
                $absensi->jarak_meter = $this->hitungJarak(
                    $instansi->latitude, $instansi->longitude,
                    (float) $data['latitude'], (float) $data['longitude'],
                );
                $absensi->is_luar_area = $absensi->jarak_meter > $instansi->radius_meter;
            }
        }

        $magang->absensi()->save($absensi);

        return $absensi;
    }

    /** Catat absen pulang pada absen hari ini. */
    public function pulang(Magang $magang): Absensi
    {
        $absensi = $this->hariIni($magang);

        if (! $absensi?->tipe->isBekerja()) {
            throw ValidationException::withMessages(['tipe' => 'Kamu belum absen masuk hari ini.']);
        }

        if ($absensi->jam_pulang !== null) {
            throw ValidationException::withMessages(['tipe' => 'Kamu sudah absen pulang hari ini.']);
        }

        $absensi->update(['jam_pulang' => now()->format('H:i:s')]);

        return $absensi;
    }

    public function hariIni(Magang $magang): ?Absensi
    {
        return $magang->absensi()->whereDate('tanggal', today())->first();
    }

    /**
     * Rekap kehadiran sampai hari ini.
     *
     * @return array{hari_kerja: int, hadir: int, izin: int, sakit: int, alpa: int, terlambat: int, persen: int}
     */
    public function rekap(Magang $magang): array
    {
        $absensi = $magang->absensi()->get();
        $tanggalAbsen = $absensi->map(fn (Absensi $a) => $a->tanggal->toDateString())->all();

        $hariKerja = 0;
        $alpa = 0;
        $sampai = $magang->tanggal_selesai->min(today());

        for ($hari = $magang->tanggal_mulai->copy(); $hari->lte($sampai); $hari->addDay()) {
            if (! Instansi::utama()->isHariKerja($hari)) {
                continue;
            }

            $sudahAbsen = in_array($hari->toDateString(), $tanggalAbsen);

            // Hari ini belum dihitung alpa, karena masih ada waktu untuk absen.
            if (! $sudahAbsen && $hari->isToday()) {
                continue;
            }

            $hariKerja++;
            $alpa += $sudahAbsen ? 0 : 1;
        }

        $hadir = $absensi->filter(fn (Absensi $a) => $a->tipe->isBekerja())->count();

        return [
            'hari_kerja' => $hariKerja,
            'hadir' => $hadir,
            'izin' => $absensi->where('tipe', TipeAbsen::Izin)->count(),
            'sakit' => $absensi->where('tipe', TipeAbsen::Sakit)->count(),
            'alpa' => $alpa,
            'terlambat' => $absensi->where('is_terlambat', true)->count(),
            'persen' => $hariKerja > 0 ? min(100, (int) round($hadir / $hariKerja * 100)) : 0,
        ];
    }

    /** Jarak dua titik di bumi dalam meter (rumus Haversine). */
    public function hitungJarak(float $lat1, float $lng1, float $lat2, float $lng2): int
    {
        $jariJariBumi = 6371000;

        $selisihLat = deg2rad($lat2 - $lat1);
        $selisihLng = deg2rad($lng2 - $lng1);

        $a = sin($selisihLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($selisihLng / 2) ** 2;

        return (int) round($jariJariBumi * 2 * asin(min(1, sqrt($a))));
    }

    private function pastikanBolehAbsen(Magang $magang, TipeAbsen $tipe): void
    {
        $pesan = match (true) {
            ! $magang->isBerjalan() => 'Periode magang kamu belum mulai atau sudah berakhir.',
            ! Instansi::utama()->isHariKerja(today()) => 'Hari ini bukan hari kerja.',
            $this->hariIni($magang) !== null => 'Kamu sudah absen hari ini.',
            $tipe === TipeAbsen::Wfh && ! Instansi::utama()->isHariWfh(today()) => 'Hari ini bukan jadwal WFH.',
            default => null,
        };

        if ($pesan !== null) {
            throw ValidationException::withMessages(['tipe' => $pesan]);
        }
    }
}
