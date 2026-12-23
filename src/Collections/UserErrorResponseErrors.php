<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\UserErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class UserErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
