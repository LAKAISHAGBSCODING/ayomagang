<?php

namespace App\Enums;

enum SistemKerja: string
{
    case Wfo = 'wfo';
    case Wfh = 'wfh';
    case Hybrid = 'hybrid';

    public function label(): string
    {
        return match ($this) {
            self::Wfo => 'Di kantor',
            self::Wfh => 'Dari rumah',
            self::Hybrid => 'Hybrid',
        };
    }
}
