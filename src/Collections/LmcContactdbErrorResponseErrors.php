<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\LmcContactdbErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class LmcContactdbErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
