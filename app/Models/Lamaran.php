<?php

namespace App\Models;

use App\Enums\StatusLamaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Proses seleksi. Setelah diterima, datanya dilanjutkan oleh model Magang. */
class Lamaran extends Model
{
    protected $table = 'lamaran';

    protected $fillable = [
        'kode',
        'lowongan_id',
        'ketua_id',
        'motivasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'surat_pengantar_path',
        'status',
        'alasan_tolak',
        'wawancara_pada',
        'wawancara_tempat',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusLamaran::class,
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'wawancara_pada' => 'datetime',
        ];
    }

    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(Lowongan::class, 'lowongan_id');
    }

    public function ketua(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ketua_id');
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(AnggotaLamaran::class, 'lamaran_id');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatLamaran::class, 'lamaran_id')->orderBy('id');
    }

    public function magang(): HasMany
    {
        return $this->hasMany(Magang::class, 'lamaran_id');
    }

    /** Lamaran yang diikuti seorang peserta, sebagai ketua maupun anggota. */
    public function scopeMilikPeserta(Builder $query, User $user): void
    {
        $query->whereHas('anggota', fn (Builder $q) => $q->where('user_id', $user->id));
    }

    /** Lamaran yang masuk ke sebuah perusahaan. */
    public function scopeMilikPerusahaan(Builder $query, int $perusahaanId): void
    {
        $query->whereHas('lowongan', fn (Builder $q) => $q->where('perusahaan_id', $perusahaanId));
    }

    public function isKelompok(): bool
    {
        return $this->anggota->count() > 1;
    }
}
