<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\AccountProvisioningCatalog\Catalog\Item;
use \TypedArray\TypedCollection;

final class AccountProvisioningCatalogCatalog extends TypedCollection
{
    protected Item $type;
}
