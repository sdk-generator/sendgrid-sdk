<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum OutboundIpType: string
{
    case Dedicated = 'dedicated';
    case Shared = 'shared';
}
