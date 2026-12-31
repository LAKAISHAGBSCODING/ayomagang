<?php

namespace App\Services;

use App\Enums\Konfirmasi;
use App\Enums\StatusLamaran;
use App\Enums\StatusMagang;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\Magang;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Alur lamaran dari dikirim sampai menjadi magang. */
class LamaranService
{
    /**
     * Kirim lamaran baru, perorangan atau berkelompok.
     *
     * @param  array<string, mixed>  $data
     * @param  Collection<int, User>  $teman  anggota selain ketua
     */
    public function kirim(Lowongan $lowongan, User $ketua, array $data, Collection $teman, ?UploadedFile $surat): Lamaran
    {
        $this->pastikanBisaMelamar($lowongan, $ketua, 'motivasi');
        $teman->each(fn (User $orang) => $this->pastikanBisaMelamar($lowongan, $orang, 'anggota'));

        // Transaction: kalau satu langkah gagal, semua langkah dibatalkan.
        return DB::transaction(function () use ($lowongan, $ketua, $data, $teman, $surat) {
            $lamaran = $lowongan->lamaran()->create([
                'kode' => 'AM-'.Str::upper(Str::random(8)),
                'ketua_id' => $ketua->id,
                'motivasi' => $data['motivasi'],
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'surat_pengantar_path' => $surat?->store('surat-pengantar'),
                'status' => StatusLamaran::Dikirim,
            ]);

            $lamaran->anggota()->create(['user_id' => $ketua->id, 'konfirmasi' => Konfirmasi::Setuju]);

            foreach ($teman as $orang) {
                $lamaran->anggota()->create(['user_id' => $orang->id, 'konfirmasi' => Konfirmasi::Menunggu]);
            }

            $this->catatRiwayat($lamaran, $ketua, 'Lamaran dikirim.');

            return $lamaran;
        });
    }

    /**
     * Pindahkan lamaran ke status berikutnya.
     *
     * @param  array<string, mixed>  $data
     */
    public function ubahStatus(Lamaran $lamaran, StatusLamaran $tujuan, User $pelaku, array $data = []): void
    {
        DB::transaction(function () use ($lamaran, $tujuan, $pelaku, $data) {
            // Kunci barisnya dulu, supaya dua orang tidak memproses lamaran yang sama bersamaan.
            $lamaran = Lamaran::whereKey($lamaran->id)->lockForUpdate()->firstOrFail();

            if (! $lamaran->status->bisaPindahKe($tujuan)) {
                throw ValidationException::withMessages([
                    'status' => "Lamaran berstatus {$lamaran->status->label()} tidak bisa diubah menjadi {$tujuan->label()}.",
                ]);
            }

            if ($tujuan === StatusLamaran::Diterima) {
                $this->buatMagang($lamaran, (int) $data['pembimbing_id']);
            }

            $lamaran->update(match ($tujuan) {
                StatusLamaran::Wawancara => [
                    'status' => $tujuan,
                    'wawancara_pada' => $data['wawancara_pada'],
                    'wawancara_tempat' => $data['wawancara_tempat'],
                ],
                StatusLamaran::Ditolak => ['status' => $tujuan, 'alasan_tolak' => $data['catatan']],
                default => ['status' => $tujuan],
            });

            $this->catatRiwayat($lamaran, $pelaku, $data['catatan'] ?? null);
        });
    }

    /** Buat data magang untuk setiap anggota yang setuju. */
    private function buatMagang(Lamaran $lamaran, int $pembimbingId): void
    {
        $lowongan = Lowongan::whereKey($lamaran->lowongan_id)->lockForUpdate()->firstOrFail();
        $peserta = $lamaran->anggota()->with('user')->where('konfirmasi', Konfirmasi::Setuju)->get()->pluck('user');

        if ($peserta->count() > $lowongan->sisaKuota()) {
            throw ValidationException::withMessages([
                'status' => "Sisa kuota tinggal {$lowongan->sisaKuota()} orang.",
            ]);
        }

        foreach ($peserta as $orang) {
            if ($orang->magangAktif() !== null) {
                throw ValidationException::withMessages(['status' => "{$orang->name} sedang magang di tempat lain."]);
            }

            Magang::create([
                'lamaran_id' => $lamaran->id,
                'lowongan_id' => $lowongan->id,
                'perusahaan_id' => $lowongan->perusahaan_id,
                'peserta_id' => $orang->id,
                'pembimbing_id' => $pembimbingId,
                'tanggal_mulai' => $lamaran->tanggal_mulai,
                'tanggal_selesai' => $lamaran->tanggal_selesai,
                'status' => StatusMagang::Aktif,
            ]);
        }
    }

    private function pastikanBisaMelamar(Lowongan $lowongan, User $user, string $kolom): void
    {
        $sudahMelamar = $lowongan->lamaran()
            ->milikPeserta($user)
            ->whereIn('status', StatusLamaran::yangBerjalan())
            ->exists();

        $pesan = match (true) {
            $user->magangAktif() !== null => "{$user->name} masih punya magang yang aktif.",
            $sudahMelamar => "{$user->name} sudah punya lamaran yang diproses di lowongan ini.",
            default => null,
        };

        if ($pesan !== null) {
            throw ValidationException::withMessages([$kolom => $pesan]);
        }
    }

    private function catatRiwayat(Lamaran $lamaran, User $pelaku, ?string $catatan): void
    {
        $lamaran->riwayat()->create([
            'user_id' => $pelaku->id,
            'status' => $lamaran->status,
            'catatan' => $catatan,
        ]);
    }
}
