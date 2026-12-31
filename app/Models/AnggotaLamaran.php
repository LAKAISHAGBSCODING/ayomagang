<?php

namespace App\Models;

use App\Enums\Konfirmasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnggotaLamaran extends Model
{
    protected $table = 'anggota_lamaran';

    protected $fillable = [
        'lamaran_id',
        'user_id',
        'konfirmasi',
    ];

    protected function casts(): array
    {
        return [
            'konfirmasi' => Konfirmasi::class,
        ];
    }

    public function lamaran(): BelongsTo
    {
        return $this->belongsTo(Lamaran::class, 'lamaran_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
