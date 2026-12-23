<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum EmailLogsMessageStatus: string
{
    case Blocked = 'blocked';
    case Bounced = 'bounced';
    case Deferred = 'deferred';
    case Delivered = 'delivered';
    case Dropped = 'dropped';
    case Processed = 'processed';
}
