<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - IpAddressManagementItems
 * - IpAddressManagementRegion
 * - IpAddressManagementRegion2
 * - IpAddressManagementRegion3
 * - IpProvisioningRegion
 * - IpProvisioningRegion1
 * - IpProvisioningRegion2
 * - LinkBrandingRegion
 * - Region5
 * - Region6
 */
enum AddressManagementItemsEnum: string
{
    case Eu = 'eu';
    case Us = 'us';
}
