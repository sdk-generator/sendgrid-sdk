<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - WinnerCriteria
 */
enum WinnerCriteriaEnum: string
{
    case Click = 'click';
    case Manual = 'manual';
    case Open = 'open';
}
