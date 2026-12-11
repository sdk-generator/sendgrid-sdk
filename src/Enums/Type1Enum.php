<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - BounceType1
 * - EmailActivityBounceType
 */
enum Type1Enum: string
{
    case Hard = 'hard';
    case Soft = 'soft';
}
