<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\McTestErrorResponse;

use \SendGridSDK\DTOs\McTestErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
