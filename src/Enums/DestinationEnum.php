<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * The third-party application you would like to forward your email events to.
 *
 * Used by:
 * - Destination
 * - Destination1
 * - Destination2
 * - Destination3
 */
enum DestinationEnum: string
{
    case Segment = 'Segment';
}
