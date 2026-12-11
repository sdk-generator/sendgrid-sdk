<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - AbPhase
 * - AbPhase1
 */
enum PhaseEnum: string
{
    case All = 'all';
    case Send = 'send';
    case Test = 'test';
}
