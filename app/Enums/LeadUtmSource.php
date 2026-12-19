<?php

namespace App\Enums;

enum LeadUtmSource: string
{
	case WEBSITE    = 'website';    // Główna strona internetowa firmy
	case LANDING    = 'landing';    // Dedykowany landing page (strona docelowa)
	case NEWSLETTER = 'newsletter'; // Kampania e-mail marketingowa / baza subskrybentów
	case EVENT      = 'event';      // Targi, konferencje, eventy branżowe
	case REFERRAL   = 'referral';   // Polecenie / Rekomendacja (od klienta, partnera)
	case TRADER     = 'trader';     // Własny kontakt / inicjatywa handlowca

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
