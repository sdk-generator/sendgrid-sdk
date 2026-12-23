<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ApiKeyResponse;
use \TypedArray\TypedCollection;

final class ListApiKeyResponse200Result extends TypedCollection
{
    protected ApiKeyResponse $type;
}
