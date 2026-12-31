<?php

namespace App\Models;

use App\Enums\Konfirmasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnggotaPendaftaran extends Model
{
    protected $table = 'anggota_pendaftaran';

    protected $fillable = [
        'pendaftaran_id',
        'user_id',
        'konfirmasi',
    ];

    protected function casts(): array
    {
        return [
            'konfirmasi' => Konfirmasi::class,
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
