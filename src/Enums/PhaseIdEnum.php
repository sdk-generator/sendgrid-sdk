<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - AbPhaseId
 */
enum PhaseIdEnum: string
{
    case Send = 'send';
    case Test = 'test';
}
