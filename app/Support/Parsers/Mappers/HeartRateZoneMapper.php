<?php

namespace App\Support\Parsers\Mappers;

class HeartRateZoneMapper
{
    public const FIVE_ZONE_SYSTEM = [
        1 => [
            'name' => 'Very light',
        ],
        2 => [
            'name' => 'Light',
        ],
        3 => [
            'name' => 'Moderate',
        ],
        4 => [
            'name' => 'Hard',
        ],
        5 => [
            'name' => 'Maximum',
        ],
    ];

    public const FOUR_ZONE_SYSTEM = [
        2 => [
            'name' => 'Light',
        ],
        3 => [
            'name' => 'Moderate',
        ],
        4 => [
            'name' => 'Hard',
        ],
        5 => [
            'name' => 'Maximum',
        ],
    ];

    public const THREE_ZONE_SYSTEM = [
        1 => [
            'name' => 'Light',
        ],
        2 => [
            'name' => 'Moderate',
        ],
        3 => [
            'name' => 'Maximum',
        ],
    ];

    public static function forZoneCount(int $zoneCount): array
    {
        return match ($zoneCount) {
            5 => self::FIVE_ZONE_SYSTEM,
            4 => self::FOUR_ZONE_SYSTEM,
            3 => self::THREE_ZONE_SYSTEM,
            default => [],
        };
    }
}
