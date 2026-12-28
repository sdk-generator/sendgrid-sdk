<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum EmailActivityBounceType: string
{
    case Hard = 'hard';
    case Soft = 'soft';
}
