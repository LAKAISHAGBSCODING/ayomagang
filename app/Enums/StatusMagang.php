<?php

namespace App\Enums;

enum StatusMagang: string
{
    case Aktif = 'aktif';
    case Selesai = 'selesai';
    case Berhenti = 'berhenti';

    public function label(): string
    {
        return match ($this) {
            self::Aktif => 'Aktif',
            self::Selesai => 'Selesai',
            self::Berhenti => 'Berhenti',
        };
    }

    /** Warna lencana di tampilan. */
    public function warna(): string
    {
        return match ($this) {
            self::Aktif => 'biru',
            self::Selesai => 'hijau',
            self::Berhenti => 'merah',
        };
    }
}
