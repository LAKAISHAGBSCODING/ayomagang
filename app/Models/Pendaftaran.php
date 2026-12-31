<?php

namespace App\Models;

use App\Enums\StatusPendaftaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Proses seleksi. Setelah diterima, datanya dilanjutkan oleh model Magang. */
class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    protected $fillable = [
        'kode',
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
            'status' => StatusPendaftaran::class,
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'wawancara_pada' => 'datetime',
        ];
    }

    public function ketua(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ketua_id');
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(AnggotaPendaftaran::class, 'pendaftaran_id');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatPendaftaran::class, 'pendaftaran_id')->orderBy('id');
    }

    public function magang(): HasMany
    {
        return $this->hasMany(Magang::class, 'pendaftaran_id');
    }

    /** Pendaftaran yang diikuti seorang peserta, sebagai ketua maupun anggota. */
    public function scopeMilikPeserta(Builder $query, User $user): void
    {
        $query->whereHas('anggota', fn (Builder $q) => $q->where('user_id', $user->id));
    }

    public function isKelompok(): bool
    {
        return $this->anggota->count() > 1;
    }
}
