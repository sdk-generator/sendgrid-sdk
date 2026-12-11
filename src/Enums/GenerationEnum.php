<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - Generation
 * - Generation1
 */
enum GenerationEnum: string
{
    case Dynamic = 'dynamic';
    case Legacy = 'legacy';
}
