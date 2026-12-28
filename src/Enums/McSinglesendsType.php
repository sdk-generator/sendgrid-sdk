<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum McSinglesendsType: string
{
    case Content = 'content';
    case Subject = 'subject';
}
