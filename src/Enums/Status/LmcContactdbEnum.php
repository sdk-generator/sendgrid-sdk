<?php

declare(strict_types=1);

namespace SendGridSDK\Enums\Status;

/**
 * Used by:
 * - LmcContactdbStatus
 * - McContactsStatus
 */
enum LmcContactdbEnum: string
{
    case Failure = 'failure';
    case Pending = 'pending';
    case Ready = 'ready';
}
