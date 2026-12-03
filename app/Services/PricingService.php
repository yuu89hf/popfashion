<?php

namespace App\Services;

class PricingService
{
    /** @var array<string, int> */
    public const SIZE_ADJUSTMENTS = [
        'S'   => -10000,
        'M'   => -5000,
        'L'   => 0,
        'XL'  => 15000,
        '2XL' => 30000,
    ];

    public static function sizeAdjustment(string $size): int
    {
        $key = strtoupper(trim($size));

        return self::SIZE_ADJUSTMENTS[$key] ?? 0;
    }

    public static function unitPriceForSize(int $basePrice, string $size): int
    {
        return max(1000, $basePrice + self::sizeAdjustment($size));
    }

    public static function formatAdjustmentLabel(string $size): string
    {
        $delta = self::sizeAdjustment($size);
        if ($delta === 0) {
            return 'Harga Dasar';
        }

        $prefix = $delta > 0 ? '+' : '-';

        return $prefix . 'Rp ' . number_format(abs($delta), 0, ',', '.');
    }
}
