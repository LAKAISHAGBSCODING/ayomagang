<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/** Data tambahan khusus peserta (relasi one-to-one dengan users). */
class ProfilPeserta extends Model
{
    protected $table = 'profil_peserta';

    protected $fillable = [
        'user_id',
        'kampus',
        'jurusan',
        'nim',
        'cv_path',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Simpan CV baru, lalu hapus yang lama setelah yang baru aman tersimpan. */
    public function gantiCv(UploadedFile $file): void
    {
        $cvLama = $this->cv_path;
        $this->update(['cv_path' => $file->store('cv')]);

        if ($cvLama !== null) {
            Storage::delete($cvLama);
        }
    }
}
