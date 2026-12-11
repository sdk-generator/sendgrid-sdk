<?php

declare(strict_types=1);

namespace SendGridSDK\Enums\Type;

/**
 * Used by:
 * - SubusersType
 * - SubusersType1
 */
enum SubusersEnum: string
{
    case Nonrecurring = 'nonrecurring';
    case Recurring = 'recurring';
    case Unlimited = 'unlimited';
}
