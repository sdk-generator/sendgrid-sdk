<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Patch\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateApiKeyNameResponse500Errors extends TypedCollection
{
    protected Item $type;
}
