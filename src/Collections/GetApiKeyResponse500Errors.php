<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetApiKeyResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class GetApiKeyResponse500Errors extends TypedCollection
{
    protected GetApiKeyResponse500ErrorsItem $type;
}
