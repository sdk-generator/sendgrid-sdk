<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum ScheduledSendsStatus2: string
{
    case Cancel = 'cancel';
    case Pause = 'pause';
}
