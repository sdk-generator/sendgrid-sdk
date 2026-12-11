<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - IpAddressManagementRegion1
 * - Region4
 * - Region7
 */
enum AddressManagementRegion1Enum: string
{
    case All = 'all';
    case Eu = 'eu';
    case Us = 'us';
}
