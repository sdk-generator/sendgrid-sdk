<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - SortByDirection
 * - SortByDirection1
 * - SortByDirection2
 */
enum DirectionEnum: string
{
    case Asc = 'asc';
    case Desc = 'desc';
}
