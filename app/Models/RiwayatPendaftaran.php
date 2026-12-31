<?php

namespace App\Models;

use App\Enums\StatusPendaftaran;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Catatan setiap perubahan status, dipakai untuk fitur lacak pendaftaran. */
class RiwayatPendaftaran extends Model
{
    protected $table = 'riwayat_pendaftaran';

    protected $fillable = [
        'pendaftaran_id',
        'user_id',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusPendaftaran::class,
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
