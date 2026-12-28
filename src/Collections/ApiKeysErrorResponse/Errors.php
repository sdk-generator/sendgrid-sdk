<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\ApiKeysErrorResponse;

use \SendGridSDK\DTOs\ApiKeysErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
