<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum LinkBrandingType: string
{
    case Cname = 'cname';
    case Mx = 'mx';
    case Txt = 'txt';
}
