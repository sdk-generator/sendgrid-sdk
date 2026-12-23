<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum AbPhase1: string
{
    case All = 'all';
    case Send = 'send';
    case Test = 'test';
}
