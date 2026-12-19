<?php

namespace App\Enums\Roles;

use App\Traits\Enums\HasValues;

enum UserRole: string
{
    use HasValues;

        // Główna administracja i techniczne
    case SUPERADMIN = 'superadmin';
    case ADMIN = 'admin';
    case USER = 'user';

        // Obsługa treści i społeczności
    case MODERATOR = 'moderator';
    case SUPPORT = 'support';
    case EDITOR = 'editor';
    case AUTHOR = 'author';

        // Klienci i biznes
    case ACCOUNTANT = 'accountant';
    case PARTNER = 'partner';
    case PREMIUM = 'premium';
    case TRADER = 'trader';

        // Bany, specjalne stany konta obsługiwane przez Middleware.
    case DISABLE_LOGIN = 'disable_login';

    /**
     * Zwraca role, które reprezentują blokady lub stany konta.
     * Przydatne w middleware do szybkiego sprawdzania restrykcji.
     */
    public static function restrictionRoles(): array
    {
        return [
            self::DISABLE_LOGIN->value,
        ];
    }
}
