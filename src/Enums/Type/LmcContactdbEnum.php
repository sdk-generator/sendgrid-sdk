<?php

declare(strict_types=1);

namespace SendGridSDK\Enums\Type;

/**
 * Used by:
 * - LmcContactdbType
 */
enum LmcContactdbEnum: string
{
    case Date = 'date';
    case Number = 'number';
    case Text = 'text';
}
