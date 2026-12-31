<?php

namespace App\Enums;

enum TipeAbsen: string
{
    case Wfo = 'wfo';
    case Wfh = 'wfh';
    case Izin = 'izin';
    case Sakit = 'sakit';

    public function label(): string
    {
        return match ($this) {
            self::Wfo => 'Hadir',
            self::Wfh => 'WFH',
            self::Izin => 'Izin',
            self::Sakit => 'Sakit',
        };
    }

    /** Warna lencana di tampilan. */
    public function warna(): string
    {
        return match ($this) {
            self::Wfo => 'hijau',
            self::Wfh => 'biru',
            self::Izin => 'kuning',
            self::Sakit => 'kuning',
        };
    }

    /** Hadir di kantor atau WFH, berarti wajib foto dan bisa absen pulang. */
    public function isBekerja(): bool
    {
        return in_array($this, [self::Wfo, self::Wfh]);
    }
}
