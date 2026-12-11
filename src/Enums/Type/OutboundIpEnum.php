<?php

declare(strict_types=1);

namespace SendGridSDK\Enums\Type;

/**
 * Used by:
 * - OutboundIpType
 * - OutboundIpType1
 */
enum OutboundIpEnum: string
{
    case Dedicated = 'dedicated';
    case Shared = 'shared';
}
