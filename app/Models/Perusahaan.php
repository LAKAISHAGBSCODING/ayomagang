<?php

namespace App\Models;

use App\Enums\StatusPerusahaan;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perusahaan extends Model
{
    protected $table = 'perusahaan';

    protected $fillable = [
        'pemilik_id',
        'nama',
        'slug',
        'bidang',
        'kota',
        'alamat',
        'website',
        'deskripsi',
        'status',
        'catatan_verifikasi',
        'latitude',
        'longitude',
        'radius_meter',
        'jam_masuk',
        'jam_pulang',
        'toleransi_menit',
        'hari_kerja',
        'hari_wfh',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusPerusahaan::class,
            'latitude' => 'float',
            'longitude' => 'float',
            'hari_kerja' => 'array',
            'hari_wfh' => 'array',
        ];
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    public function pembimbing(): HasMany
    {
        return $this->hasMany(User::class, 'perusahaan_id');
    }

    public function lowongan(): HasMany
    {
        return $this->hasMany(Lowongan::class, 'perusahaan_id');
    }

    public function magang(): HasMany
    {
        return $this->hasMany(Magang::class, 'perusahaan_id');
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class, 'perusahaan_id');
    }

    public function isDisetujui(): bool
    {
        return $this->status === StatusPerusahaan::Disetujui;
    }

    public function isHariKerja(CarbonInterface $tanggal): bool
    {
        return in_array($tanggal->dayOfWeekIso, $this->hari_kerja);
    }

    public function isHariWfh(CarbonInterface $tanggal): bool
    {
        return in_array($tanggal->dayOfWeekIso, $this->hari_wfh);
    }
}
