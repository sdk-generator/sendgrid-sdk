<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\UserErrorResponse;

use \SendGridSDK\DTOs\UserErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
