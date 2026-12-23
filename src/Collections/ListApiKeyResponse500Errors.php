<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\ApiKeys\Get\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class ListApiKeyResponse500Errors extends TypedCollection
{
    protected Item $type;
}
