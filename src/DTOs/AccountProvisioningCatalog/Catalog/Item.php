<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\AccountProvisioningCatalog\Catalog;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\AccountProvisioningOfferingV1;
use \SendGridSDK\DTOs\AccountProvisioningCatalog\Catalog\Item\Entitlements;

final class Item extends DTO
{
    public Entitlements $entitlements;

    public AccountProvisioningOfferingV1 $offering;
}
