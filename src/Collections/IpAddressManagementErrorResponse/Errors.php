<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\IpAddressManagementErrorResponse;

use \SendGridSDK\DTOs\IpAddressManagementErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
