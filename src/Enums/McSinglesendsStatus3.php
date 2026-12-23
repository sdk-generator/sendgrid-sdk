<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum McSinglesendsStatus3: string
{
    case Draft = 'draft';
    case Scheduled = 'scheduled';
    case Triggered = 'triggered';
}
