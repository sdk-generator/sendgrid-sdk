<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - Accept
 * - Accept1
 */
enum AcceptEnum: string
{
    case Applicationjson = 'application/json';
    case Textcsv = 'text/csv';
}
