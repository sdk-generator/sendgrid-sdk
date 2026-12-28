<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\LmcContactdbErrorResponse;

use \SendGridSDK\DTOs\LmcContactdbErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
