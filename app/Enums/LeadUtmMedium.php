<?php

namespace App\Enums;

enum LeadUtmMedium: string
{
	case MARKETING = 'marketing'; // Działania reklamowe i płatne kampanie online
	case ORGANIC   = 'organic';   // Bezpłatny ruch z wyszukiwarek (SEO)
	case PANEL     = 'panel';     // Ręczne wprowadzenie przez pracownika w systemie
	case COLDCALL  = 'coldcall';  // Aktywne pozyskanie przez telefon wychodzący

	public static function values(): array
	{
		return array_column(self::cases(), 'value');
	}

	public static function array(): array
	{
		return array_combine(
			array_column(self::cases(), 'name'),
			array_column(self::cases(), 'value')
		);
	}
}
