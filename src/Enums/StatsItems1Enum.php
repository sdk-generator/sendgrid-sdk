<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - McStatsItems1
 * - McStatsItems2
 */
enum StatsItems1Enum: string
{
    case AbPhase = 'ab_phase';
    case AbVariation = 'ab_variation';
}
