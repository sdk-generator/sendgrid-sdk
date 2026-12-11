<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - Verdict
 */
enum VerdictEnum: string
{
    case Invalid = 'Invalid';
    case Risky = 'Risky';
    case Valid = 'Valid';
}
