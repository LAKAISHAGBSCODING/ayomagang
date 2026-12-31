<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Data tambahan khusus peserta (relasi one-to-one dengan users). */
class ProfilPeserta extends Model
{
    protected $table = 'profil_peserta';

    protected $fillable = [
        'user_id',
        'kampus',
        'jurusan',
        'nim',
        'tentang',
        'cv_path',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
