<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Get\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class GetApiKeyResponse500Errors extends TypedCollection
{
    protected Item $type;
}
