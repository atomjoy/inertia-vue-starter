<?php

namespace App\Support;

use Illuminate\Support\Str;

class Normalize
{
    /**
     * Normalize request url for seo.
     *
     * @param string $url
     * @return string
     */
    public static function url(?string $url): string
    {
        return Str::of((string) $url)->trim()->lower()->rtrim('/')->start('/')->toString();
    }

    /**
     * Convert a decimal amount (e.g. "49.99" or "49,99") to integer cents using BCMath.
     *
     * @param string|int|float $amount
     * @return int
     */
    public static function toCents(string|int|float $amount): int
    {
        $normalized = str_replace(',', '.', trim((string) $amount));

        return (int) bcmul($normalized, '100', 0);
    }

    /**
     * Convert a int amount to decimal.
     *
     * @param string|int $amount
     * @return string
     */
    public static function toDecimal(string|int $amount): string
    {
        return bcdiv((string) $amount, '100', 2);
    }
}
