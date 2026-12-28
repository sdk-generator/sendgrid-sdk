<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum AbPhaseId: string
{
    case Send = 'send';
    case Test = 'test';
}
