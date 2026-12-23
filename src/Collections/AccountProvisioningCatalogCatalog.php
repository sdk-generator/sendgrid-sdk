<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\AccountProvisioningCatalogCatalogItem;
use \TypedArray\TypedCollection;

final class AccountProvisioningCatalogCatalog extends TypedCollection
{
    protected AccountProvisioningCatalogCatalogItem $type;
}
