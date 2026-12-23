<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SubusersErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class SubusersErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
