<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SuppressionsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class SuppressionsErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
