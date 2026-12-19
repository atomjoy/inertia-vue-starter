<?php

namespace App\Enums\Permissions;

use App\Traits\Enums\HasValues;

enum CommunityPermission: string
{
    use HasValues;

    // Forum dyskusyjne
    case COMMENT_MODERATE = 'community.comment.moderate';
    case COMMENT_PIN = 'community.comment.pin';

        // Zasób: USER, Akcja: BAN
    case USER_BAN = 'community.user.ban';
}
