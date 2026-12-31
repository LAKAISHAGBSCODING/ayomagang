<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ulasan extends Model
{
    protected $table = 'ulasan';

    protected $fillable = [
        'magang_id',
        'perusahaan_id',
        'rating',
        'isi',
        'is_anonim',
        'is_tampil',
    ];

    protected function casts(): array
    {
        return [
            'is_anonim' => 'boolean',
            'is_tampil' => 'boolean',
        ];
    }

    public function magang(): BelongsTo
    {
        return $this->belongsTo(Magang::class, 'magang_id');
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id');
    }

    public function namaPenulis(): string
    {
        return $this->is_anonim ? 'Alumni magang' : $this->magang->peserta->name;
    }
}
