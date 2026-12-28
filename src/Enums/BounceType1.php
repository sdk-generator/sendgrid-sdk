<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum BounceType1: string
{
    case Hard = 'hard';
    case Soft = 'soft';
}
