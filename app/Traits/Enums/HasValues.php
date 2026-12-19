<?php

namespace App\Traits\Enums;

trait HasValues
{
    /**
     * Wymusza istnienie metody cases() i ucisza błąd Intelephense.
     *
     * @return array<int, \BackedEnum>
     */
    abstract public static function cases(): array;

    /**
     * Zwraca tablicę czystych wartości ze wszystkich case'ów.
     *
     * @return array<int, string|int>
     */
    public static function values(): array
    {
        return array_column(static::cases(), 'value');
    }
}
