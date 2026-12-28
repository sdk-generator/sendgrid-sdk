<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\AccountProvisioningCatalog;

use \SendGridSDK\DTOs\AccountProvisioningCatalog\Catalog\Item;
use \TypedArray\TypedCollection;

final class Catalog extends TypedCollection
{
    protected Item $type;
}
