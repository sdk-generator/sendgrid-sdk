<?php

declare(strict_types=1);

namespace SendGridSDK\Enums\Type;

/**
 * Used by:
 * - AlertsType
 * - AlertsType1
 * - Type2
 * - Type3
 */
enum AlertsEnum: string
{
    case StatsNotification = 'stats_notification';
    case UsageLimit = 'usage_limit';
}
