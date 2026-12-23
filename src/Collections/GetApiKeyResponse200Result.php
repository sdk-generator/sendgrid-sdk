<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ApiKeyScopesResponse;
use \TypedArray\TypedCollection;

final class GetApiKeyResponse200Result extends TypedCollection
{
    protected ApiKeyScopesResponse $type;
}
