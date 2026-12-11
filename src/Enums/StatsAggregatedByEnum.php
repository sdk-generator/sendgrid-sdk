<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - McStatsAggregatedBy
 */
enum StatsAggregatedByEnum: string
{
    case Day = 'day';
    case Total = 'total';
}
