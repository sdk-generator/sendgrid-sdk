<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\McTestErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class McTestErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
