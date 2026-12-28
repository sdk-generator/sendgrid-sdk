<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum McSegmentsType: string
{
    case Automation = 'automation';
    case SingleSend = 'single_send';
}
