<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $fillable = [
        'magang_id',
        'dinilai_oleh',
        'kedisiplinan',
        'kerja_sama',
        'komunikasi',
        'inisiatif',
        'kemampuan_teknis',
        'nilai_akhir',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'nilai_akhir' => 'float',
        ];
    }

    /** Aspek yang dinilai: nama kolom => label. */
    public const ASPEK = [
        'kedisiplinan' => 'Kedisiplinan',
        'kerja_sama' => 'Kerja sama',
        'komunikasi' => 'Komunikasi',
        'inisiatif' => 'Inisiatif',
        'kemampuan_teknis' => 'Kemampuan teknis',
    ];

    public function magang(): BelongsTo
    {
        return $this->belongsTo(Magang::class, 'magang_id');
    }

    public function penilai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dinilai_oleh');
    }

    public function predikat(): string
    {
        return match (true) {
            $this->nilai_akhir >= 85 => 'Sangat baik',
            $this->nilai_akhir >= 75 => 'Baik',
            $this->nilai_akhir >= 60 => 'Cukup',
            default => 'Perlu ditingkatkan',
        };
    }
}
