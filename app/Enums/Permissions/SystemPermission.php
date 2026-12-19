<?php

namespace App\Enums\Permissions;

use App\Traits\Enums\HasValues;

/**
 * Zarządzanie systemem nie ludźmi.
 *
 * Module: SYSTEM, Zasób: RECORD, Akcja: FORCE_DELETE
 * Permission: system.record.force-delete
 */
enum SystemPermission: string
{
    use HasValues;

    // Developer access
    case BETA_FEATURE_ACCESS = 'system.beta-feature.access';

        // No limits
    case LIMIT_BYPASS = 'system.limit.bypass';

        // Remove softDeleted
    case RECORD_FORCE_DELETE = 'system.record.force-delete';
}
