<?php

declare(strict_types=1);

namespace SendGridSDK\Enums\Type;

/**
 * Used by:
 * - UserType
 * - UserType1
 * - UserType2
 */
enum UserEnum: string
{
    case Admin = 'admin';
    case Owner = 'owner';
    case Teammate = 'teammate';
}
