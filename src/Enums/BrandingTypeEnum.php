<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - LinkBrandingType
 * - LinkBrandingType1
 */
enum BrandingTypeEnum: string
{
    case Cname = 'cname';
    case Mx = 'mx';
    case Txt = 'txt';
}
