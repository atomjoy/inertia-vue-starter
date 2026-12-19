<?php

namespace App\Enums\Permissions;

use App\Traits\Enums\HasValues;

enum DonationPermission: string
{
    use HasValues;

    case UPDATE = 'donation.update';
}
