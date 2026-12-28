<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ApiKeyScopesResponse;
use \TypedArray\TypedCollection;

final class ApiKeyScopesResponseArray extends TypedCollection
{
    protected ApiKeyScopesResponse $type;
}
