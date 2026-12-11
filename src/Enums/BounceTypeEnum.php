<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * The type of bounce that occurred.
 *
 * - `bounce` typically means that the message is permanently undeliverable (hard bounce).
 * - `blocked` indicates that the message was temporarily undeliverable (soft bounce).
 *
 * Used by:
 * - LogsBounceType
 */
enum BounceTypeEnum: string
{
    case Blocked = 'blocked';
    case Bounce = 'bounce';
}
