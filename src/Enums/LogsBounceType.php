<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum LogsBounceType: string
{
    case Blocked = 'blocked';
    case Bounce = 'bounce';
}
