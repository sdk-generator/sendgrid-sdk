<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\SuppressionsErrorResponse;

use \SendGridSDK\DTOs\SuppressionsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
