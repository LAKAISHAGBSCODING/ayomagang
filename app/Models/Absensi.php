<?php

namespace App\Models;

use App\Enums\TipeAbsen;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'magang_id',
        'tanggal',
        'tipe',
        'jam_masuk',
        'jam_pulang',
        'is_terlambat',
        'foto_path',
        'latitude',
        'longitude',
        'jarak_meter',
        'is_luar_area',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tipe' => TipeAbsen::class,
            'tanggal' => 'date',
            'is_terlambat' => 'boolean',
            'is_luar_area' => 'boolean',
        ];
    }

    public function magang(): BelongsTo
    {
        return $this->belongsTo(Magang::class, 'magang_id');
    }
}
