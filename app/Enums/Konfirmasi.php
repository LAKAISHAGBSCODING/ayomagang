<?php

namespace App\Enums;

enum Konfirmasi: string
{
    case Menunggu = 'menunggu';
    case Setuju = 'setuju';
    case Menolak = 'menolak';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Belum konfirmasi',
            self::Setuju => 'Setuju',
            self::Menolak => 'Menolak',
        };
    }

    /** Warna lencana di tampilan. */
    public function warna(): string
    {
        return match ($this) {
            self::Menunggu => 'kuning',
            self::Setuju => 'hijau',
            self::Menolak => 'merah',
        };
    }
}
