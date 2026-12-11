<?php

declare(strict_types=1);

namespace SendGridSDK\Enums\Status;

/**
 * Used by:
 * - ScheduledSendsStatus
 * - ScheduledSendsStatus1
 * - ScheduledSendsStatus2
 */
enum ScheduledSendsEnum: string
{
    case Cancel = 'cancel';
    case Pause = 'pause';
}
