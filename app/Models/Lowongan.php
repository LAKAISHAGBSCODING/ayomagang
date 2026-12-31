<?php

namespace App\Models;

use App\Enums\SistemKerja;
use App\Enums\StatusLowongan;
use App\Enums\StatusMagang;
use App\Enums\StatusPerusahaan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lowongan extends Model
{
    protected $table = 'lowongan';

    protected $fillable = [
        'perusahaan_id',
        'dibuat_oleh',
        'judul',
        'slug',
        'bidang',
        'kota',
        'sistem_kerja',
        'uang_saku',
        'durasi_bulan',
        'kuota',
        'maks_anggota',
        'bisa_untuk_kampus',
        'deskripsi',
        'persyaratan',
        'batas_lamar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'sistem_kerja' => SistemKerja::class,
            'status' => StatusLowongan::class,
            'bisa_untuk_kampus' => 'boolean',
            'batas_lamar' => 'date',
        ];
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id');
    }

    public function lamaran(): HasMany
    {
        return $this->hasMany(Lamaran::class, 'lowongan_id');
    }

    public function magang(): HasMany
    {
        return $this->hasMany(Magang::class, 'lowongan_id');
    }

    /** Lowongan yang boleh dilihat dan dilamar umum. */
    public function scopeTerbuka(Builder $query): void
    {
        $query->where('status', StatusLowongan::Buka)
            ->whereDate('batas_lamar', '>=', today())
            ->whereHas('perusahaan', fn (Builder $q) => $q->where('status', StatusPerusahaan::Disetujui));
    }

    /**
     * Saring lowongan berdasarkan isian form pencarian.
     *
     * @param  array<string, mixed>  $filter
     */
    public function scopeSaring(Builder $query, array $filter): void
    {
        $query
            ->when($filter['cari'] ?? null, function (Builder $q, string $kata) {
                $q->where(function (Builder $q) use ($kata) {
                    $q->where('judul', 'like', "%{$kata}%")
                        ->orWhere('bidang', 'like', "%{$kata}%")
                        ->orWhereHas('perusahaan', fn (Builder $q) => $q->where('nama', 'like', "%{$kata}%"));
                });
            })
            ->when($filter['kota'] ?? null, fn (Builder $q, string $kota) => $q->where('kota', $kota))
            ->when($filter['sistem_kerja'] ?? null, fn (Builder $q, string $sistem) => $q->where('sistem_kerja', $sistem))
            ->when($filter['dibayar'] ?? null, fn (Builder $q) => $q->whereNotNull('uang_saku'))
            ->when($filter['kampus'] ?? null, fn (Builder $q) => $q->where('bisa_untuk_kampus', true))
            ->when($filter['kelompok'] ?? null, fn (Builder $q) => $q->where('maks_anggota', '>', 1));
    }

    public function isTerbuka(): bool
    {
        return $this->status === StatusLowongan::Buka
            && $this->batas_lamar->gte(today())
            && $this->perusahaan->isDisetujui();
    }

    /** Kuota dikurangi peserta yang sudah diterima (yang berhenti tidak dihitung). */
    public function sisaKuota(): int
    {
        $terisi = $this->magang()->where('status', '!=', StatusMagang::Berhenti)->count();

        return max(0, $this->kuota - $terisi);
    }
}
