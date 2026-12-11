<?php

declare(strict_types=1);

namespace SendGridSDK\Enums\Region;

/**
 * Used by:
 * - DestinationRegion
 * - DestinationRegion1
 * - DestinationRegion2
 */
enum DestinationEnum: string
{
    case EU = 'EU';
    case US = 'US';
}
