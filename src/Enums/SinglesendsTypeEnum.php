<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - McSinglesendsType
 */
enum SinglesendsTypeEnum: string
{
    case Content = 'content';
    case Subject = 'subject';
}
