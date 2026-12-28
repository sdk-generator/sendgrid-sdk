<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum SubusersType: string
{
    case Nonrecurring = 'nonrecurring';
    case Recurring = 'recurring';
    case Unlimited = 'unlimited';
}
