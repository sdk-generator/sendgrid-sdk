<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - Generations
 */
enum GenerationsEnum: string
{
    case Dynamic = 'dynamic';
    case Legacy = 'legacy';
    case Legacydynamic = 'legacy,dynamic';
}
