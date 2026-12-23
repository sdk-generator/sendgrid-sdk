<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ApiKeysErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class ApiKeysErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
