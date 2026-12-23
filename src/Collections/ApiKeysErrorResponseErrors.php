<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ApiKeysErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class ApiKeysErrorResponseErrors extends TypedCollection
{
    protected ApiKeysErrorResponseErrorsItem $type;
}
