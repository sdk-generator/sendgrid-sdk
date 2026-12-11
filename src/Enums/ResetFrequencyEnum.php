<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - ResetFrequency
 * - ResetFrequency1
 */
enum ResetFrequencyEnum: string
{
    case Daily = 'daily';
    case Monthly = 'monthly';
    case Weekly = 'weekly';
}
