<?php

namespace App\Models;

use App\Enums\StatusMagang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/** Magang yang sedang atau sudah dijalani satu peserta. */
class Magang extends Model
{
    protected $table = 'magang';

    protected $fillable = [
        'lamaran_id',
        'lowongan_id',
        'perusahaan_id',
        'peserta_id',
        'pembimbing_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusMagang::class,
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function lamaran(): BelongsTo
    {
        return $this->belongsTo(Lamaran::class, 'lamaran_id');
    }

    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(Lowongan::class, 'lowongan_id');
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id');
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peserta_id');
    }

    public function pembimbing(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembimbing_id');
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'magang_id');
    }

    public function logbook(): HasMany
    {
        return $this->hasMany(Logbook::class, 'magang_id');
    }

    public function penilaian(): HasOne
    {
        return $this->hasOne(Penilaian::class, 'magang_id');
    }

    public function ulasan(): HasOne
    {
        return $this->hasOne(Ulasan::class, 'magang_id');
    }

    public function isAktif(): bool
    {
        return $this->status === StatusMagang::Aktif;
    }

    /** Magang aktif dan hari ini ada di dalam periodenya. */
    public function isBerjalan(): bool
    {
        return $this->isAktif() && today()->betweenIncluded($this->tanggal_mulai, $this->tanggal_selesai);
    }
}
