<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\IpAddressManagementErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class IpAddressManagementErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
