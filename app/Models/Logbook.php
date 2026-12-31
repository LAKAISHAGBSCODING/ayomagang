<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Logbook extends Model
{
    protected $table = 'logbook';

    protected $fillable = [
        'magang_id',
        'tanggal',
        'judul',
        'kegiatan',
        'kendala',
        'foto_path',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function magang(): BelongsTo
    {
        return $this->belongsTo(Magang::class, 'magang_id');
    }

    public function komentar(): HasMany
    {
        return $this->hasMany(KomentarLogbook::class, 'logbook_id')->oldest();
    }
}
