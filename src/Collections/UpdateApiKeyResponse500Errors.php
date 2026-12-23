<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId\Put\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateApiKeyResponse500Errors extends TypedCollection
{
    protected Item $type;
}
