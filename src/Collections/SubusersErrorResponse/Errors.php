<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\SubusersErrorResponse;

use \SendGridSDK\DTOs\SubusersErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
