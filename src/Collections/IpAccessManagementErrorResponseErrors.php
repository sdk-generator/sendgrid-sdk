<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\IpAccessManagementErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class IpAccessManagementErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
