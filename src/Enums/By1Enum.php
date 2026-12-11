<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - AggregatedBy1
 * - AggregatedBy2
 * - AggregatedBy3
 * - StatsAggregatedBy
 * - SubusersAggregatedBy
 * - WebhooksAggregatedBy
 */
enum By1Enum: string
{
    case Day = 'day';
    case Month = 'month';
    case Week = 'week';
}
