<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum LmcContactdbStatus: string
{
    case Failure = 'failure';
    case Pending = 'pending';
    case Ready = 'ready';
}
