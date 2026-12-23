<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum McSegments20Type: string
{
    case Automation = 'automation';
    case SingleSend = 'single_send';
}
