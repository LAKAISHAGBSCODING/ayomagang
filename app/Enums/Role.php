<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Pembimbing = 'pembimbing';
    case Peserta = 'peserta';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Pembimbing => 'Pembimbing',
            self::Peserta => 'Peserta',
        };
    }
}
