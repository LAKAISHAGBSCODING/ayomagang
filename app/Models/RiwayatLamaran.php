<?php

namespace App\Models;

use App\Enums\StatusLamaran;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Catatan setiap perubahan status, dipakai untuk fitur lacak lamaran. */
class RiwayatLamaran extends Model
{
    protected $table = 'riwayat_lamaran';

    protected $fillable = [
        'lamaran_id',
        'user_id',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusLamaran::class,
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
