<?php

namespace App\Enums\Permissions;

use App\Traits\Enums\HasValues;

enum PartnerPermission: string
{
    use HasValues;

    // Sekcja: Panel / Statystyki
    case PANEL_VIEW = 'partner.panel.view';

        // Sekcja: Prowizje
    case COMMISSION_VIEW = 'partner.commission.view';

        // Sekcja: Metody płatności
    case PAYMENT_METHOD_MANAGE = 'partner.payment-method.manage';

        // Sekcja: Wypłaty
    case PAYOUT_REQUEST = 'partner.payout.request';
    case PAYOUT_VIEW    = 'partner.payout.view';
}
