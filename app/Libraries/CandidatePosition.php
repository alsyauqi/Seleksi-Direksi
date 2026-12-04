<?php

namespace App\Libraries;

class CandidatePosition
{
    private const POSITIONS = [
        'Direktur Utama',
        'Direktur Keuangan',
        'Direktur Sumber Daya Manusia dan Umum',
        'Direktur Layanan dan Pengembangan Usaha',
        'Direktur Teknologi dan Media Baru',
        'Direktur Program dan Produksi',
    ];

    public static function all(): array
    {
        return self::POSITIONS;
    }

    public static function isValid(string $position): bool
    {
        return in_array($position, self::POSITIONS, true);
    }

    public static function requiresNip(string $position): bool
    {
        return in_array($position, ['Direktur Keuangan', 'Direktur Sumber Daya Manusia dan Umum'], true);
    }
}
