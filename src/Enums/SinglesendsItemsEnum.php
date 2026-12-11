<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - McSinglesendsItems
 * - McSinglesendsStatus1
 * - McSinglesendsStatus2
 * - McSinglesendsStatus3
 */
enum SinglesendsItemsEnum: string
{
    case Draft = 'draft';
    case Scheduled = 'scheduled';
    case Triggered = 'triggered';
}
