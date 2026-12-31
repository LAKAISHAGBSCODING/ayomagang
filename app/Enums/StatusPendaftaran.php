<?php

namespace App\Enums;

enum StatusPendaftaran: string
{
    case Dikirim = 'dikirim';
    case Ditinjau = 'ditinjau';
    case Wawancara = 'wawancara';
    case Diterima = 'diterima';
    case Ditolak = 'ditolak';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::Dikirim => 'Dikirim',
            self::Ditinjau => 'Ditinjau',
            self::Wawancara => 'Wawancara',
            self::Diterima => 'Diterima',
            self::Ditolak => 'Belum lolos',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    /** Warna lencana di tampilan. */
    public function warna(): string
    {
        return match ($this) {
            self::Dikirim => 'biru',
            self::Ditinjau => 'kuning',
            self::Wawancara => 'ungu',
            self::Diterima => 'hijau',
            self::Ditolak => 'merah',
            self::Dibatalkan => 'abu',
        };
    }

    /** Status yang prosesnya sudah selesai dan tidak bisa diubah lagi. */
    public function isFinal(): bool
    {
        return in_array($this, [self::Diterima, self::Ditolak, self::Dibatalkan]);
    }

    /**
     * Aturan alur pendaftaran: dari status ini boleh pindah ke mana saja.
     *
     * Dikirim -> Ditinjau -> Wawancara -> Diterima / Ditolak
     * Tahap tengah boleh dilewati, tetapi tidak boleh mundur.
     */
    public function bisaPindahKe(self $tujuan): bool
    {
        $pilihan = match ($this) {
            self::Dikirim => [self::Ditinjau, self::Wawancara, self::Diterima, self::Ditolak, self::Dibatalkan],
            self::Ditinjau => [self::Wawancara, self::Diterima, self::Ditolak, self::Dibatalkan],
            // Wawancara ke Wawancara = ganti jadwal.
            self::Wawancara => [self::Wawancara, self::Diterima, self::Ditolak, self::Dibatalkan],
            default => [],
        };

        return in_array($tujuan, $pilihan);
    }

    /** @return array<int, string> */
    public static function yangBerjalan(): array
    {
        return [self::Dikirim->value, self::Ditinjau->value, self::Wawancara->value];
    }
}
