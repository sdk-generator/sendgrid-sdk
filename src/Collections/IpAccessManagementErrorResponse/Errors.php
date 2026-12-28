<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\IpAccessManagementErrorResponse;

use \SendGridSDK\DTOs\IpAccessManagementErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
