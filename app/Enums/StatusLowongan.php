<?php

namespace App\Enums;

enum StatusLowongan: string
{
    case Draf = 'draf';
    case Buka = 'buka';
    case Tutup = 'tutup';

    public function label(): string
    {
        return match ($this) {
            self::Draf => 'Draf',
            self::Buka => 'Dibuka',
            self::Tutup => 'Ditutup',
        };
    }

    /** Warna lencana di tampilan. */
    public function warna(): string
    {
        return match ($this) {
            self::Draf => 'abu',
            self::Buka => 'hijau',
            self::Tutup => 'merah',
        };
    }
}
