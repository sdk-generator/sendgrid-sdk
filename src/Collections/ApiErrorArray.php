<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ApiError;
use \TypedArray\TypedCollection;

final class ApiErrorArray extends TypedCollection
{
    protected ApiError $type;
}
