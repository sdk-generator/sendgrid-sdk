<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class AccountProvisioningCatalogCatalogItem extends DTO
{
    public AccountProvisioningCatalogCatalogItemEntitlements $entitlements;

    public AccountProvisioningOfferingV1 $offering;
}
