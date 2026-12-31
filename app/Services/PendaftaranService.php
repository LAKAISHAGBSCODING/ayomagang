<?php

namespace App\Services;

use App\Enums\Konfirmasi;
use App\Enums\StatusMagang;
use App\Enums\StatusPendaftaran;
use App\Models\Magang;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Alur pendaftaran dari dikirim sampai menjadi magang. */
class PendaftaranService
{
    /**
     * Kirim pendaftaran baru, perorangan atau berkelompok.
     *
     * @param  array<string, mixed>  $data
     * @param  Collection<int, User>  $teman  anggota selain ketua
     */
    public function kirim(User $ketua, array $data, Collection $teman, ?UploadedFile $surat): Pendaftaran
    {
        $this->pastikanBisaMendaftar($ketua, 'motivasi');
        $teman->each(fn (User $orang) => $this->pastikanBisaMendaftar($orang, 'anggota'));

        // Transaction: kalau satu langkah gagal, semua langkah dibatalkan.
        return DB::transaction(function () use ($ketua, $data, $teman, $surat) {
            $pendaftaran = Pendaftaran::create([
                'kode' => 'AM-'.Str::upper(Str::random(8)),
                'ketua_id' => $ketua->id,
                'motivasi' => $data['motivasi'],
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'surat_pengantar_path' => $surat?->store('surat-pengantar'),
                'status' => StatusPendaftaran::Dikirim,
            ]);

            $pendaftaran->anggota()->create(['user_id' => $ketua->id, 'konfirmasi' => Konfirmasi::Setuju]);

            foreach ($teman as $orang) {
                $pendaftaran->anggota()->create(['user_id' => $orang->id, 'konfirmasi' => Konfirmasi::Menunggu]);
            }

            $this->catatRiwayat($pendaftaran, $ketua, 'Pendaftaran dikirim.');

            return $pendaftaran;
        });
    }

    /**
     * Pindahkan pendaftaran ke status berikutnya.
     *
     * @param  array<string, mixed>  $data
     */
    public function ubahStatus(Pendaftaran $pendaftaran, StatusPendaftaran $tujuan, User $pelaku, array $data = []): void
    {
        DB::transaction(function () use ($pendaftaran, $tujuan, $pelaku, $data) {
            // Kunci barisnya dulu, supaya dua orang tidak memproses pendaftaran yang sama bersamaan.
            $pendaftaran = Pendaftaran::whereKey($pendaftaran->id)->lockForUpdate()->firstOrFail();

            if (! $pendaftaran->status->bisaPindahKe($tujuan)) {
                throw ValidationException::withMessages([
                    'status' => "Pendaftaran berstatus {$pendaftaran->status->label()} tidak bisa diubah menjadi {$tujuan->label()}.",
                ]);
            }

            if ($tujuan === StatusPendaftaran::Diterima) {
                $this->buatMagang($pendaftaran, (int) $data['pembimbing_id']);
            }

            $pendaftaran->update(match ($tujuan) {
                StatusPendaftaran::Wawancara => [
                    'status' => $tujuan,
                    'wawancara_pada' => $data['wawancara_pada'],
                    'wawancara_tempat' => $data['wawancara_tempat'],
                ],
                StatusPendaftaran::Ditolak => ['status' => $tujuan, 'alasan_tolak' => $data['catatan']],
                default => ['status' => $tujuan],
            });

            $this->catatRiwayat($pendaftaran, $pelaku, $data['catatan'] ?? null);
        });
    }

    /** Buat data magang untuk setiap anggota yang setuju. */
    private function buatMagang(Pendaftaran $pendaftaran, int $pembimbingId): void
    {
        $peserta = $pendaftaran->anggota()->with('user')->where('konfirmasi', Konfirmasi::Setuju)->get()->pluck('user');

        foreach ($peserta as $orang) {
            if ($orang->magangAktif() !== null) {
                throw ValidationException::withMessages(['status' => "{$orang->name} sedang magang di tempat lain."]);
            }

            Magang::create([
                'pendaftaran_id' => $pendaftaran->id,
                'peserta_id' => $orang->id,
                'pembimbing_id' => $pembimbingId,
                'tanggal_mulai' => $pendaftaran->tanggal_mulai,
                'tanggal_selesai' => $pendaftaran->tanggal_selesai,
                'status' => StatusMagang::Aktif,
            ]);
        }
    }

    private function pastikanBisaMendaftar(User $user, string $kolom): void
    {
        $sudahMendaftar = Pendaftaran::milikPeserta($user)
            ->whereIn('status', StatusPendaftaran::yangBerjalan())
            ->exists();

        $pesan = match (true) {
            $user->magangAktif() !== null => "{$user->name} masih punya magang yang aktif.",
            $sudahMendaftar => "{$user->name} sudah punya pendaftaran yang masih diproses.",
            default => null,
        };

        if ($pesan !== null) {
            throw ValidationException::withMessages([$kolom => $pesan]);
        }
    }

    private function catatRiwayat(Pendaftaran $pendaftaran, User $pelaku, ?string $catatan): void
    {
        $pendaftaran->riwayat()->create([
            'user_id' => $pelaku->id,
            'status' => $pendaftaran->status,
            'catatan' => $catatan,
        ]);
    }
}
