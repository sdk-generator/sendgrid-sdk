<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - Operator
 */
enum OperatorEnum: string
{
    case Contains = 'contains';
    case Eq = 'eq';
    case Gt = 'gt';
    case Lt = 'lt';
    case Ne = 'ne';
}
