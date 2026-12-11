<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - EmailActivityStatus
 * - EmailActivityStatus1
 * - EmailActivityStatus3
 */
enum ActivityStatusEnum: string
{
    case Delivered = 'delivered';
    case NotDelivered = 'not_delivered';
    case Processed = 'processed';
}
