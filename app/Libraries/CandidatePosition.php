<?php

namespace App\Libraries;

class CandidatePosition
{
    private const POSITIONS = [
        'Direktur Utama',
        'Direktur Keuangan',
        'Direktur SDM dan Umum',
        'Direktur LPU',
        'Direktur TMB',
        'Direktur PP',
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
        return in_array($position, ['Direktur Keuangan', 'Direktur SDM dan Umum'], true);
    }
}
