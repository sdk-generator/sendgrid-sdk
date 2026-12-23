<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum McSinglesendsStatus1: string
{
    case Draft = 'draft';
    case Scheduled = 'scheduled';
    case Triggered = 'triggered';
}
