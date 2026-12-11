<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - PermissionType
 * - PermissionType1
 */
enum PermissionTypeEnum: string
{
    case Admin = 'admin';
    case Restricted = 'restricted';
}
