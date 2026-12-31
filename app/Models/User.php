<?php

namespace App\Models;

use App\Enums\Role;
use App\Enums\StatusMagang;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

/** Semua akun: admin, pembimbing, dan peserta. Dibedakan lewat kolom role. */
class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'perusahaan_id',
        'no_hp',
        'is_aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => Role::class,
            'is_aktif' => 'boolean',
        ];
    }

    public function profil(): HasOne
    {
        return $this->hasOne(ProfilPeserta::class, 'user_id');
    }

    /** Perusahaan tempat pembimbing bekerja. */
    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id');
    }

    /** Magang yang diikuti (untuk peserta). */
    public function magang(): HasMany
    {
        return $this->hasMany(Magang::class, 'peserta_id');
    }

    /** Magang yang dibimbing (untuk pembimbing). */
    public function bimbingan(): HasMany
    {
        return $this->hasMany(Magang::class, 'pembimbing_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    public function isPembimbing(): bool
    {
        return $this->role === Role::Pembimbing;
    }

    public function isPeserta(): bool
    {
        return $this->role === Role::Peserta;
    }

    /** Pembimbing yang mendaftarkan perusahaan, boleh mengatur perusahaan dan tim. */
    public function isPemilikPerusahaan(): bool
    {
        return $this->perusahaan !== null && $this->perusahaan->pemilik_id === $this->id;
    }

    public function magangAktif(): ?Magang
    {
        return $this->magang()->where('status', StatusMagang::Aktif)->first();
    }

    public function punyaCv(): bool
    {
        return filled($this->profil?->cv_path);
    }
}
