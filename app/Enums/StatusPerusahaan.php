<?php

namespace App\Enums;

enum StatusPerusahaan: string
{
    case Menunggu = 'menunggu';
    case Disetujui = 'disetujui';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu verifikasi',
            self::Disetujui => 'Terverifikasi',
            self::Ditolak => 'Ditolak',
        };
    }

    /** Warna lencana di tampilan. */
    public function warna(): string
    {
        return match ($this) {
            self::Menunggu => 'kuning',
            self::Disetujui => 'hijau',
            self::Ditolak => 'merah',
        };
    }
}
