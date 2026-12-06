<?php

/*
|--------------------------------------------------------------------------
| Presentation helpers
|--------------------------------------------------------------------------
|
| Small, globally available formatting helpers shared by the Blade views.
| Loaded through Composer's "files" autoload.
|
*/

if (! function_exists('euro')) {
    /**
     * Format an amount using Italian conventions, e.g. 1250 -> "1.250,00 €".
     */
    function euro(int|float $value): string
    {
        return number_format((float) $value, 2, ',', '.').' €';
    }
}

if (! function_exists('italian_date')) {
    /**
     * Format an ISO date (Y-m-d) as an Italian short date, e.g. "12/03/2026".
     */
    function italian_date(string $isoDate): string
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $isoDate);

        return $date instanceof DateTimeImmutable ? $date->format('d/m/Y') : $isoDate;
    }
}

if (! function_exists('discount_percent')) {
    /**
     * Percentage discount, rounded to the nearest integer.
     */
    function discount_percent(int|float $original, int|float $discounted): int
    {
        if ($original <= 0) {
            return 0;
        }

        return (int) round((($original - $discounted) / $original) * 100);
    }
}
