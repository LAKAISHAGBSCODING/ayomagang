<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/** Data instansi pemilik web ini. Tabelnya hanya berisi satu baris. */
class Instansi extends Model
{
    protected $table = 'instansi';

    protected $fillable = [
        'nama',
        'bidang',
        'kota',
        'alamat',
        'website',
        'deskripsi',
        'is_pendaftaran_buka',
        'syarat',
        'maks_anggota',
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
            'is_pendaftaran_buka' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
            'hari_kerja' => 'array',
            'hari_wfh' => 'array',
        ];
    }

    /** Ambil satu-satunya baris. once() membuat query-nya cukup sekali per halaman. */
    public static function utama(): self
    {
        return once(fn () => self::query()->firstOrFail());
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
