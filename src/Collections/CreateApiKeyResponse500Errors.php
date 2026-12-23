<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\ApiKeys\Post\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class CreateApiKeyResponse500Errors extends TypedCollection
{
    protected Item $type;
}
