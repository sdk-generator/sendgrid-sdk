<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum LinkBrandingType1: string
{
    case Cname = 'cname';
    case Mx = 'mx';
    case Txt = 'txt';
}
