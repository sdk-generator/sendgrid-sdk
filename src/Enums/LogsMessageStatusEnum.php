<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * **A summary of the message status based on which events have occurred.**
 *
 * - processed: `processed`
 * - dropped: `drop`, `cancel_drop`
 * - deferred: `deferred`
 * - bounced: `bounce`
 * - blocked: `bounce` (type=`block`)
 * - delivered: `delivered`, `click`, `open`
 *
 * Used by:
 * - EmailLogsMessageStatus
 */
enum LogsMessageStatusEnum: string
{
    case Blocked = 'blocked';
    case Bounced = 'bounced';
    case Deferred = 'deferred';
    case Delivered = 'delivered';
    case Dropped = 'dropped';
    case Processed = 'processed';
}
